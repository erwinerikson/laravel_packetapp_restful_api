# Packet API Spec
### (in user access)

## Get Packet

Endpoint : GET /api/packets/{id}

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Success",
    "data": {
        "id": "PK0000000001",
        "pick_up_courier": "BBB",
        "delivery_courier": null,
        "seller_id": 0,
        "photo_packet_label": "http://localhost:8000/images/2026050805414876238773-48b4-4314-9795-db9c0b33dc75.webp",
        "packet_area_code": null,
        "pick_up_date": "2026-05-08 05:41:48",
        "delivery_date": null,
        "delivered_date": null,
        "transaction_date": null,
        "user_transaction": 50,
        "price_packet": 50,
        "shipping_cost": 10,
        "is_paid_cash": 0,
        "is_return_packet": 0,
        "status_packet": 0
    }
}
```

Response Body (Failed) :

```json
{
    "header": {
        "statusCode": 404,
        "responseType": "application/json"
    },
    "message": {
        "id": [
            "Packet not found."
        ]
    },
    "data": null
}
```

## Update Packet

Endpoint : PUT /api/packets/{id}

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Request Body :

```json
{
  "delivery_courier" : "CDF",                   // put if only want to update delivery_courier
  "packet_area_code" : "AAA",                   // put if only want to update packet_area_code
  "delivery_date" : "2025-10-20 11:23:54",      // put if only want to update delivery_date     | Pattern = "Y-m-d H:i:s"
  "delivered_date" : "2025-10-20 11:23:54",     // put if only want to update delivered_date    | Pattern = "Y-m-d H:i:s"
  "transaction_date" : "2025-10-20 11:23:54",   // put if only want to update transaction_date  | Pattern = "Y-m-d H:i:s"
  "user_transaction" : 1,                       // put if only want to update user_transaction
  "price_packet" : "20",                        // put if only want to update price_packet
  "shipping_cost" : "10",                       // put if only want to update shipping_cost
  "is_paid_cash" : "0",                         // put if only want to update is_paid_cash      | must be between 0 and 3
  "is_return_packet" : "0",                     // put if only want to update is_return_packet  | must be between 0 and 3
  "status_packet" : "2"                         // put if only want to update status_packet     | must be between 0 and 4
}
```

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Success",
    "data": {
        "id": "PK0000000001",
        "pick_up_courier": "BBB",
        "delivery_courier": null,
        "seller_id": 0,
        "photo_packet_label": "http://localhost:8000/images/2026050805414876238773-48b4-4314-9795-db9c0b33dc75.webp",
        "packet_area_code": null,
        "pick_up_date": "2026-05-08 05:41:48",
        "delivery_date": null,
        "delivered_date": null,
        "transaction_date": null,
        "user_transaction": 50,
        "price_packet": 50,
        "shipping_cost": 10,
        "is_paid_cash": 0,
        "is_return_packet": 0,
        "status_packet": 0
    }
}
```
Response Body (Failed) :

```json
{
    "header": {
        "statusCode": 400,
        "responseType": "application/json"
    },
    "message": {
        "delivery_date": [
            "The delivery date field must match the format Y-m-d H:i:s."
        ]
    },
    "data": null
}
```

## Search (List) Packet

Endpoint : GET /api/packets

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Request Params

```json
{
    "id": "PK0000000001",               // Optional
    "pick_up_courier" : "BBB",          // Optional
    "delivery_courier" : "CCC",         // Optional
    "seller_id" : "seller",             // Optional
    "packet_area_code" : "JKT",         // Optional
    "pick_up_date" : "2026-02-22",      // Optional | pattern = "Y-m-d"
    "delivery_date" : "2026-02-22",     // Optional | pattern = "Y-m-d"
    "delivered_date" : "2026-02-22",    // Optional | pattern = "Y-m-d"
    "transaction_date" : "2026-02-22",  // Optional | pattern = "Y-m-d"
    "user_transaction" : "user",        // Optional
    "price_packet" : "20",              // Optional
    "shipping_cost" : "10",             // Optional
    "is_paid_cash" : "0",               // Optional | must be between 0 and 3
    "is_return_packet" : "1",           // Optional | must be between 0 and 3
    "status_packet" : "3",              // Optional | must be between 0 and 4
    "page" : "0",                       // Optional | default 0
    "size" : "10"                       // Optional | default 10
}
```

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Success",
    "current_page": 1,
    "data": [
        {
            "id": "PK0000000001",
            "pick_up_courier": "BBB",
            "delivery_courier": null,
            "seller_id": 0,
            "photo_packet_label": "http://localhost:8000/images/2026050805414876238773-48b4-4314-9795-db9c0b33dc75.webp",
            "packet_area_code": null,
            "pick_up_date": "2026-05-08 05:41:48",
            "delivery_date": null,
            "delivered_date": null,
            "transaction_date": null,
            "user_transaction": 50,
            "price_packet": 50,
            "shipping_cost": 10,
            "is_paid_cash": 0,
            "is_return_packet": 0,
            "status_packet": 0
        },
        {
            "id": "PK0000000002",
            "pick_up_courier": "BBB",
            "delivery_courier": null,
            "seller_id": 0,
            "photo_packet_label": "http://localhost:8000/images/2026050805414876239456-48b4-4314-9795-db9c0b33db67.webp",
            "packet_area_code": null,
            "pick_up_date": "2026-05-08 06:32:55",
            "delivery_date": null,
            "delivered_date": null,
            "transaction_date": null,
            "user_transaction": 50,
            "price_packet": 50,
            "shipping_cost": 10,
            "is_paid_cash": 0,
            "is_return_packet": 0,
            "status_packet": 0
        }
    ],
    "first_page_url": "http://127.0.0.1:8000/api/packets?page=1",
    "from": 1,
    "last_page": 1,
    "last_page_url": "http://127.0.0.1:8000/api/packets?page=1",
    "links": [
        {
            "url": null,
            "label": "&laquo; Previous",
            "page": null,
            "active": false
        },
        {
            "url": "http://127.0.0.1:8000/api/packets?page=1",
            "label": "1",
            "page": 1,
            "active": true
        },
        {
            "url": null,
            "label": "Next &raquo;",
            "page": null,
            "active": false
        }
    ],
    "next_page_url": null,
    "path": "http://127.0.0.1:8000/api/packets",
    "per_page": 10,
    "prev_page_url": null,
    "to": 2,
    "total": 2
}
```

Response Body (Failed) :

```json
{
    "header": {
        "statusCode": 400,
        "responseType": "application/json"
    },
    "message": {
        "pick_up_date": [
            "The pick up date field must match the format Y-m-d."
        ]
    },
    "data": null
}
```

## Process Cancel

Endpoint : PATCH /api/packets/cancel

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Request Body :

```json
{
    "id": "PK0000000001"  // packet ID | Max: 12 characters
}
```

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Cancel process successful.",
    "data": null
}
```

Response Body (Failed) :

```json
{
    "header": {
        "statusCode": 400,
        "responseType": "application/json"
    },
    "message": {
        "id": [
            "The id field must not be greater than 12 characters."
        ]
    },
    "data": null
}
```

## GET Transactions

Endpoint : GET /api/users/transactions/{initial}

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Success",
    "data": {
        "total_delivery_price": 340000,
        "total_price_paid_in_cash": 80000,
        "remaining_delivery_money": 260000,
        "total _shipping_cost": 170000,
        "total_fee_shipping_cost": 34000,
        "total_transactions": 294000
    }
}
```

Response Body (Failed) :

```json
{
    "header": {
        "statusCode": 404,
        "responseType": "application/json"
    },
    "message": {
        "initial": [
            "The initial not found."
        ]
    },
    "data": null
}
```

## Process Transactions

Endpoint : PATCH /api/packets/transaction

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Request Body :

```json
{
    "username": "test", // username of the user who processed the transaction
    "initial": "BBC"
}
```

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Transaction successful.",
    "data": null
}
```
Response Body (Failed) :

```json
{
    "header": {
        "statusCode": 404,
        "responseType": "application/json"
    },
    "message": {
        "initial": [
            "Courier not found."
        ]
    },
    "data": null
}
```

## Remove Packet

Endpoint : DELETE /api/packets/{id}

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Packet successfully deleted.",
    "data": null
}
```

Response Body (Failed) :

```json
{
    "header": {
        "statusCode": 404,
        "responseType": "application/json"
    },
    "message": {
        "id": [
            "Packet not found."
        ]
    },
    "data": null
}
```
