<?php

namespace App\Jobs;

use App\Models\{
    KitList,
    Product,
    ManufacturingOrderHeader,
    ManufacturingOrder,
    ManufacturingOrderSegment,
    ManufacturingOrderStation,
    ManufacturingOrderProcess,
    ManufacturingOrderStationDuration,
    KitListItem,
    KitItemSerialNumber,
    KitListItemLog
};
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Carbon\Carbon;

class CreateManufacturingOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $requestData;

    public function __construct(array $requestData)
    {
        $this->requestData = $requestData;
    }

    public function handle(): void
    {
        $data = $this->requestData;

        $product = Product::where('bom_item', $data['bom_item'])
            ->where('bom_revision_number', $data['bom_revision_number'])
            ->with(['segment.station.process'])
            ->first();

        if (!$product) {
            \Log::error("Product not found: " . json_encode($data));
            return;
        }

        $result = KitList::create([
            "kit_list_type_id" => null,
            "kit_list_status_id" => 1,
            "mo_id" => $data["mo_id"],
            "pcn_number" => $data["pcn_number"],
            "description" => $data["description"],
            "location" => $data["location"],
            "bom_item" => $data["bom_item"],
            "bom_revision_number" => $data["bom_revision_number"],
            "order_quantity" => $data["order_quantity"],
            "order_date" => $data["order_date"]
        ]);

        $moHeader = ManufacturingOrderHeader::create([
            'kit_list_id' => $result->id,
            'manufacturing_order_header_status_id' => 1,
            'ref_number' => $data["mo_id"],
            'ref_number_count' => 1,
            'product_id' => $product->id,
            'product_name' => $data["description"],
            'mo_id' => $data["mo_id"],
            'bom_item' => $data["bom_item"],
            'bom_revision_number' => $data["bom_revision_number"]
        ]);

        $this->generate_serial_key($data, $moHeader);

        foreach ($data['kit_list_items'] ?? [] as $value) {
            $res_item = KitListItem::create([
                "kit_list_id" => $result->id,
                "kit_list_item_type_id" => null,
                "kit_list_item_status_id" => 1,
                "mo_id" => $value["mo_id"],
                "item_number" => $value["item_number"],
                "group" => $value["group"],
                "ipn" => $value["ipn"],
                "description" => $value["description"],
                "type" => $value["type"],
                "manufacturing" => $value["manufacturing"],
                "manufacturing_product_code" => $value["manufacturing_product_code"],
                "source_location" => $value["source_location"],
                "stock" => $value["stock"],
                "unit_quantity" => $value["unit_quantity"],
                "mo_quantity" => $value["mo_quantity"],
                "wip_quantity" => $value["wip_quantity"],
                "pick_quantity" => $value["pick_quantity"],
                "short_quantity" => $value["short_quantity"],
                "kit_quatity" => 0,
                "received_quantity" => 0,
                "used_quantity" => 0,
                "reject_quantity" => 0,
                "unit" => $value["unit"],
                "invoice_number" => $value["invoice_number"],
                "kitted" => $value["kitted"],
                "individual_kitting" => $value["individual_kitting"],
                "track" => $value["track"],
                "rack" => $value["rack"],
                "comment" => $value["comment"]
            ]);

            if ($value["track"] === 'Serialized') {
                for ($i = 0; $i < (int) $value["mo_quantity"]; $i++) {
                    KitItemSerialNumber::create([
                        'kit_list_item_id' => $res_item->id,
                        'kit_list_item_serial_number_status_id' => 1,
                        'kit_list_part_serial_number' => $this->generateSerial(),
                        'is_scan' => 1
                    ]);
                }
            }

            KitListItemLog::create([
                'kit_list_item_id' => $res_item->id,
                'kit_list_item_status_id' => 1,
                'remarks' => '',
                'job' => '[]',
                'manage_user' => 1
            ]);
        }
    }

    public function generate_serial_key($data, $manufacturing_order_header)
    {

        $date = Carbon::now();
        $mo_id = $data['mo_id'];
        $bom_item = $data['bom_item'];
        $bom_revision_number = $data['bom_revision_number'];
        $order_quantity = (int) $data['order_quantity'];

        $product = Product::where('bom_item', $bom_item)
        ->with(['segment' => function ($query) {
            $query->with(['station' => function ($query) {
                $query->with(['process']);
            }]);
        }])
        ->first();

        for ($i = 0; $i < $order_quantity; $i++) {
            $mo_product_code = $product->product_code;

            $mo_ref_code = ManufacturingOrder::whereYear('created_at', Carbon::now())
            ->where('product_ref_code', $mo_product_code)
            ->orderBy('id', 'desc')
            ->first();

            $mo_product_count = 0;
            $mo_product_ref_code = null;

            if (!$mo_ref_code) {
                $mo_product_count = 1;
            } else {
                $mo_product_count = $mo_ref_code->product_ref_count + 1;
            }
            $mo_product_ref_code = $mo_product_code . $date->format('y') . chr(64 + $date->format('n')).sprintf("%04s", $mo_product_count);

            $manufacture_order = ManufacturingOrder::create([
                'manufacturing_order_header_id' => $manufacturing_order_header->id,
                'manufacturing_order_status_id' => 1,
                'product_id' => $product->id,
                'product_name' => $product->description,
                'mo_id' => $mo_id,
                'bom_item' => $bom_item,
                'bom_revision_number' => $bom_revision_number,
                'serial_number' => $mo_product_ref_code,
                'product_ref_code' => $mo_product_code ?? null,
                'product_ref_count' => $mo_product_count
            ]);

            $segment = $product->segment;

            foreach ($segment as $segment_key=>$segment_value) {
                $segment_result = ManufacturingOrderSegment::create([
                    'manufacturing_order_id' => $manufacture_order->id,
                    'sequence_number' => $segment_value['sequence_number'],
                    'manufacturing_order_segment_status_id' => 1,
                    'name' => $segment_value['name']
                ]);
                // $is_any = $segment_value['is_any'];
                $station = $segment_value['station'];
                foreach ($station as $station_key=>$station_value) {

                    $ref_code = ManufacturingOrderStation::whereYear('created_at', Carbon::now())
                    // ->where('is_serial', 1)
                    ->where('product_ref_code', $station_value['product_code'])
                    ->orderBy('id', 'desc')
                    ->first();

                    $count = 1;

                    $product_code = '';
                    $product_ref_code = '';

                    // $segment_id = $segment_value['id'];
                    if ($segment_key == 0) {

                        if (!$ref_code) {
                            $count = 1;
                        } else {
                            $count = $ref_code->product_ref_count + 1;
                        }

                        $is_serial = $station_value['is_serial'];
                        if ($is_serial) {
                            $product_code = $station_value['product_code'];
                            $product_ref_code = $product_code . $date->format('y') . chr(64 + $date->format('n')).sprintf("%04s", $count);
                        }

                        $station_result = ManufacturingOrderStation::create([
                            'manufacturing_order_id' => $manufacture_order->id,
                            'manufacturing_order_segment_id' => $segment_result->id,
                            'manufacturing_order_segment_sequence_number' => $segment_value['sequence_number'],
                            'manufacturing_order_station_status_id' => 1,
                            'sequence_number' => $station_value['sequence_number'],
                            'mo_id' => $mo_id,
                            'name' => $station_value['name'],
                            'product_ref_code' => $product_code,
                            'product_ref_count' => $count, // 1
                            'is_serial' => $station_value['is_serial'] ?? 0,
                            'serial_number' => $product_ref_code,
                            'top_level_serial_number' => $mo_product_ref_code
                        ]);
                    } else {
                        $station_result = ManufacturingOrderStation::create([
                            'manufacturing_order_id' => $manufacture_order->id,
                            'manufacturing_order_segment_id' => $segment_result->id,
                            'manufacturing_order_segment_sequence_number' => $segment_value['sequence_number'],
                            'manufacturing_order_station_status_id' => 1,
                            'sequence_number' => $station_value['sequence_number'],
                            'mo_id' => $mo_id,
                            'name' => $station_value['name'],
                            'product_ref_code' => $mo_product_code,
                            'product_ref_count' => $mo_product_count, // 1
                            'is_serial' => $station_value['is_serial'] ?? 0,
                            'serial_number' => $mo_product_ref_code,
                            'top_level_serial_number' => $mo_product_ref_code
                        ]);
                    }

                    $process = $station_value['process'];
                    foreach ($process as $process_key=>$process_value) {
                        ManufacturingOrderProcess::create([
                            'manufacturing_order_id' => $manufacture_order->id,
                            'manufacturing_order_station_id' => $station_result->id,
                            'manufacturing_order_process_status_id' => 1,
                            'name' => $process_value['name'],
                            'ipn_number' => $process_value['ipn_number'],
                            'is_kit_list' => $process_value['is_kit_list'],
                            'serial_quantity' => $process_value['serial_quantity'],
                            'serial_count' => $process_value['serial_quantity']
                        ]);
                    }

                }
            }

        }
    }

    public function generateSerial($length = 8) {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        return substr(str_shuffle(str_repeat($characters, $length)), 0, $length);
    }
}
