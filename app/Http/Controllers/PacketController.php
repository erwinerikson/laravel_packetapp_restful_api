<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancelProcessRequest;
use App\Http\Requests\PacketUpdateRequest;
use App\Http\Requests\TransactionProcessRequest;
use App\Http\Resources\ApiResponse;
use App\Http\Resources\PacketResource;
use App\Models\Courier;
use App\Models\Packet;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PacketController extends Controller {

    use ApiResponse;

    public function get(string $id) {

        $packet = Packet::where('id', $id)->first();
        if (empty($packet)) {
            throw new HttpResponseException($this->throwResponse('id', 'Packet not found.', 404));
        }
        
        $datares = new PacketResource($packet);
        return $this->successResponse($datares, "Success");
    }

    public function update(string $id, PacketUpdateRequest $request) {

        $data = $request->validated();
        $packet = Packet::where('id', $id)->first();
        if (empty($packet)) {
            throw new HttpResponseException($this->throwResponse('id', 'Packet not found.', 404));
        }

        $packet->fill($data);
        $packet->save();

        $datares = new PacketResource($packet);
        return $this->successResponse($datares, "Success");
    }

    public function search(Request $request) {

        $page = $request->input('page', 1);
        $size = $request->input('size', 10);

        $packets = Packet::query()
            ->when($request->input('id'), function ($query, $id) {
                $query->where('id', 'like', '%' . $id . '%');
            })
            ->when($request->input('pick_up_courier'), function ($query, $pick_up_courier) {
                $query->where('pick_up_courier', 'like', '%' . $pick_up_courier . '%');
            })
            ->when($request->input('delivery_courier'), function ($query, $delivery_courier) {
                $query->where('delivery_courier', 'like', '%' . $delivery_courier . '%');
            })
            ->when($request->input('seller_id'), function ($query, $seller_id) {
                $query->where('seller_id', 'like', '%' . $seller_id . '%');
            })
            ->when($request->input('packet_area_code'), function ($query, $packet_area_code) {
                $query->where('packet_area_code', 'like', '%' . $packet_area_code . '%');
            })
            ->when($request->input('pick_up_date'), function ($query, $pick_up_date) {
                try {
                    $query->whereDate('pick_up_date', Carbon::createFromFormat('Y-m-d', $pick_up_date)->format('Y-m-d'));
                } catch (\Throwable $th) {
                    throw new HttpResponseException($this->throwResponse('pick_up_date', 'The pick up date field must match the format Y-m-d.'));
                }
            })
            ->when($request->input('delivery_date'), function ($query, $delivery_date) {
                try {
                    $query->whereDate('delivery_date', Carbon::createFromFormat('Y-m-d', $delivery_date)->format('Y-m-d'));
                } catch (\Throwable $th) {
                    throw new HttpResponseException($this->throwResponse('delivery_date', 'The delivery date field must match the format Y-m-d.'));
                }
            })
            ->when($request->input('delivered_date'), function ($query, $delivered_date) {
                try {
                    $query->whereDate('delivered_date', Carbon::createFromFormat('Y-m-d', $delivered_date)->format('Y-m-d'));
                } catch (\Throwable $th) {
                    throw new HttpResponseException($this->throwResponse('delivery_date', 'The delivered date field must match the format Y-m-d.'));
                }
            })
            ->when($request->input('transaction_date'), function ($query, $transaction_date) {
                try {
                    $query->whereDate('transaction_date', Carbon::createFromFormat('Y-m-d', $transaction_date)->format('Y-m-d'));
                } catch (\Throwable $th) {
                    throw new HttpResponseException($this->throwResponse('delivery_date', 'The transaction date field must match the format Y-m-d.'));
                }
            })
            ->when($request->input('user_transaction'), function ($query, $user_transaction) {
                $query->where('user_transaction', $user_transaction);
            })
            ->when($request->input('price_packet'), function ($query, $price_packet) {
                $query->where('price_packet', $price_packet);
            })
            ->when($request->input('shipping_cost'), function ($query, $shipping_cost) {
                $query->where('shipping_cost', $shipping_cost);
            })
            ->when($request->input('is_paid_cash'), function ($query, $is_paid_cash) {
                $query->where('is_paid_cash', $is_paid_cash);
            })
            ->when($request->input('is_return_packet'), function ($query, $is_return_packet) {
                $query->where('is_return_packet', $is_return_packet);
            })
            ->when($request->input('status_packet'), function ($query, $status_packet) {
                $query->where('status_packet', $status_packet);
            })
            ->paginate($size, ['*'], 'page', $page);

        return $this->searchResponse($packets, "Success");
    }

    public function updateCancel(CancelProcessRequest $request) {

        $data = $request->validated();
        $packet = Packet::where('id', $data['id'])->first();
        if (empty($packet)) {
            throw new HttpResponseException($this->throwResponse('id', 'Packet not found.', 404));
        }

        $packet->status_packet = 4;
        $packet->save();

        return $this->successResponse(null, "Cancel process successful.");
    }

    public function getTransaction(string $initial) {

        $courier = Courier::where('initial', $initial)->first();
        if (empty($courier)) {
            throw new HttpResponseException($this->throwResponse('initial', 'The initial not found.', 404));
        }

        $total_delivery_price = Packet::where('delivery_courier', $initial)->where('status_packet', 2)->sum('price_packet');
        $total_price_paid_in_cash = Packet::where('pick_up_courier', $initial)->where('is_paid_cash', 1)->sum('price_packet');
        $remaining_delivery_money = $total_delivery_price - $total_price_paid_in_cash;
        $total_shipping_cost = Packet::where('delivery_courier', $initial)->where('status_packet', 2)->sum('shipping_cost');
        $total_fee_shipping_cost = $total_shipping_cost * 0.2;

        $transaction['total_delivery_price'] = $total_delivery_price * 1000;
        $transaction['total_price_paid_in_cash'] = $total_price_paid_in_cash * 1000;
        $transaction['remaining_delivery_money'] = $remaining_delivery_money * 1000;
        $transaction['total_shipping_cost'] = $total_shipping_cost * 1000;
        $transaction['total_fee_shipping_cost'] = $total_fee_shipping_cost * 1000;
        $transaction['total_transactions'] = ($remaining_delivery_money - $total_fee_shipping_cost) * 1000;

        return $this->successResponse($transaction, "Success");
    }

    public function updateTransaction(TransactionProcessRequest $request) {

        $data = $request->validated();
        $user = User::where('username', $data['username'])->first();
        if (empty($user)) {
            throw new HttpResponseException($this->throwResponse('username', 'User not found.', 404));
        }
        $courier = Courier::where('initial', $data['initial'])->first();
        if (empty($courier)) {
            throw new HttpResponseException($this->throwResponse('initial', 'Courier not found.', 404));
        }

        $paid_in_cashs = Packet::where('pick_up_courier', $data['initial'])->where('is_paid_cash', 1)->get();
        if (!empty($paid_in_cashs)) {
            foreach ($paid_in_cashs as $paid_in_cash) {
                $id = $paid_in_cash->id;
                $packet = Packet::find($id);
                $packet->is_paid_cash = 2;
                $packet->save();
            }
        }

        $deliverys = Packet::where('delivery_courier', $data['initial'])->where('status_packet', 2)->get();
        if (!empty($deliverys)) {
            foreach ($deliverys as $delivery) {
                $id = $delivery->id;
                $packetDelivery = Packet::find($id);
                $packetDelivery->transaction_date = Carbon::now()->format('Y-m-d H:i:s');
                $packetDelivery->user_transaction = $user->id;
                $packetDelivery->status_packet = 3;
                $packetDelivery->save();
            }
        }

        return $this->successResponse(null, "Transaction successful.");
    }

    public function delete(string $id) {
        
        $packets = Packet::where('id', $id)->first();
        if (empty($packets)) {
            throw new HttpResponseException($this->throwResponse('id', 'Packet not found.', 404));
        }
        $packets->delete();

        return $this->successResponse(null, "Packet successfully deleted.");
    }
}
