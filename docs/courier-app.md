# Courier Application API Spec
### (in courier access)

## Login Courier

Endpoint : POST /api/courier/login

Request Body :

```json
{
  "username" : "courier",
  "password" : "test"
}
```
Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "You have successfully logged in.",
    "data": {
        "username": "courier",
        "name": "Courier",
        "token": "5ceb948e-b76f-4671-a108-944585c619d8"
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
    "message": "The username or password wrong",
    "data": null
}
```
## Upload Packet Data

Endpoint: POST /api/packets/upload

Request Header:
- TOKEN_API_KEY: token

Request Param:
```json
{
    "pick_up_courier": "ABC",   // Required
    "seller_id": "",            // Optional
    "packet_area_code": "AAA",  // Optional
    "price_packet": 20,         // Required
    "shipping_cost": 10,        // Required
    "is_paid_cash": 0,          // Optional | Choice only 0 or 1 | Default 0 (not paid in cash)
    "is_return_packet": 0,      // Optional | Choice only 0 or 1 | Default 0 (no return packet)
    "image": base64Image webp   // Required
}
```
Response Body (Success):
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
        "seller_id": 0,
        "photo_packet_label": "http://localhost:8000/images/2026050805414876238773-48b4-4314-9795-db9c0b33dc75.webp",
        "packet_area_code": null,
        "price_packet": "50",
        "shipping_cost": "10",
        "is_paid_cash": 0,
        "is_return_packet": 0
    }
}
```
Response Body (Failed):
```json
{
    "header": {
        "statusCode": 400,
        "responseType": "application/json"
    },
    "message": {
        "pick_up_courier": [
            "The pick up courier field is required."
        ]
    },
    "data": null
}
```

## GET Packet Data based on Packet ID

Endpoint: GET /api/courier/packet/{id}

Request Header:
- TOKEN_API_KEY: token

Response Body (Success):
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
Response Body (Failed):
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
## GET Packet Data based on Packet PickUp

Endpoint: GET /api/courier/packet/pickup

Request Header:
- TOKEN_API_KEY: token

Response Body (Success):
```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Success",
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
    ]
}
```
Response Body (Failed):
```json
{
    "header": {
        "statusCode": 401,
        "responseType": "application/json"
    },
    "message": "Unauthorized",
    "data": null
}
```
## GET Packet Data based on Packet Delivery

Endpoint: GET /api/courier/packet/delivery

Request Header:
- TOKEN_API_KEY: token

Response Body (Success):
```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Success",
    "data": [
        {
            "id": "PK0000000001",
            "pick_up_courier": "BBB",
            "delivery_courier": "BBB",
            "seller_id": 0,
            "photo_packet_label": "http://localhost:8000/images/2026050805414876238773-48b4-4314-9795-db9c0b33dc75.webp",
            "packet_area_code": null,
            "pick_up_date": "2026-05-08 05:41:48",
            "delivery_date": "2026-05-08 05:41:48",
            "delivered_date": null,
            "transaction_date": null,
            "user_transaction": 50,
            "price_packet": 50,
            "shipping_cost": 10,
            "is_paid_cash": 0,
            "is_return_packet": 0,
            "status_packet": 1
        },
        {
            "id": "PK0000000002",
            "pick_up_courier": "BBB",
            "delivery_courier": "BBB",
            "seller_id": 0,
            "photo_packet_label": "http://localhost:8000/images/2026050805414876239456-48b4-4314-9795-db9c0b33db67.webp",
            "packet_area_code": null,
            "pick_up_date": "2026-05-08 06:32:55",
            "delivery_date": "2026-05-08 05:41:48",
            "delivered_date": null,
            "transaction_date": null,
            "user_transaction": 50,
            "price_packet": 50,
            "shipping_cost": 10,
            "is_paid_cash": 0,
            "is_return_packet": 0,
            "status_packet": 1
        }
    ]
}
```
Response Body (Failed):
```json
{
    "header": {
        "statusCode": 401,
        "responseType": "application/json"
    },
    "message": "Unauthorized",
    "data": null
}
```
## GET Packet Data based on Packet Delivered

Endpoint: GET /api/courier/packet/delivered

Request Header:
- TOKEN_API_KEY: token

Response Body (Success):
```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Success",
    "data": [
        {
            "id": "PK0000000001",
            "pick_up_courier": "BBB",
            "delivery_courier": "BBB",
            "seller_id": 0,
            "photo_packet_label": "http://localhost:8000/images/2026050805414876238773-48b4-4314-9795-db9c0b33dc75.webp",
            "packet_area_code": null,
            "pick_up_date": "2026-05-08 05:41:48",
            "delivery_date": "2026-05-08 05:41:48",
            "delivered_date": "2026-05-08 05:41:48",
            "transaction_date": null,
            "user_transaction": 50,
            "price_packet": 50,
            "shipping_cost": 10,
            "is_paid_cash": 0,
            "is_return_packet": 0,
            "status_packet": 2
        },
        {
            "id": "PK0000000002",
            "pick_up_courier": "BBB",
            "delivery_courier": "BBB",
            "seller_id": 0,
            "photo_packet_label": "http://localhost:8000/images/2026050805414876239456-48b4-4314-9795-db9c0b33db67.webp",
            "packet_area_code": null,
            "pick_up_date": "2026-05-08 06:32:55",
            "delivery_date": "2026-05-08 05:41:48",
            "delivered_date": "2026-05-08 05:41:48",
            "transaction_date": null,
            "user_transaction": 50,
            "price_packet": 50,
            "shipping_cost": 10,
            "is_paid_cash": 0,
            "is_return_packet": 0,
            "status_packet": 3
        }
    ]
}
```
Response Body (Failed):
```json
{
    "header": {
        "statusCode": 401,
        "responseType": "application/json"
    },
    "message": "Unauthorized",
    "data": null
}
```
## GET Packet Data Cancel

Endpoint: GET /api/courier/packet/cancel

Request Header:
- TOKEN_API_KEY: token

Response Body (Success):
```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Success",
    "data": [
        {
            "id": "PK0000000001",
            "pick_up_courier": "BBB",
            "delivery_courier": "BBB",
            "seller_id": 0,
            "photo_packet_label": "http://localhost:8000/images/2026050805414876238773-48b4-4314-9795-db9c0b33dc75.webp",
            "packet_area_code": null,
            "pick_up_date": "2026-05-08 05:41:48",
            "delivery_date": "2026-05-08 05:41:48",
            "delivered_date": "2026-05-08 05:41:48",
            "transaction_date": null,
            "user_transaction": 50,
            "price_packet": 50,
            "shipping_cost": 10,
            "is_paid_cash": 0,
            "is_return_packet": 0,
            "status_packet": 4
        },
        {
            "id": "PK0000000002",
            "pick_up_courier": "BBB",
            "delivery_courier": "BBB",
            "seller_id": 0,
            "photo_packet_label": "http://localhost:8000/images/2026050805414876239456-48b4-4314-9795-db9c0b33db67.webp",
            "packet_area_code": null,
            "pick_up_date": "2026-05-08 06:32:55",
            "delivery_date": "2026-05-08 05:41:48",
            "delivered_date": "2026-05-08 05:41:48",
            "transaction_date": null,
            "user_transaction": 50,
            "price_packet": 50,
            "shipping_cost": 10,
            "is_paid_cash": 0,
            "is_return_packet": 0,
            "status_packet": 4
        }
    ]
}
```
Response Body (Failed):
```json
{
    "header": {
        "statusCode": 401,
        "responseType": "application/json"
    },
    "message": "Unauthorized",
    "data": null
}
```
## PATCH Packet Update is being Delivery

Endpoint: PATCH /api/courier/delivery

Request Header:
- TOKEN_API_KEY: token

Request Body:
```json
    "id"        : packet id
```

Response Body (Success):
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
        "delivery_courier": "BBB",
        "seller_id": 0,
        "photo_packet_label": "http://localhost:8000/images/2026050805414876238773-48b4-4314-9795-db9c0b33dc75.webp",
        "packet_area_code": null,
        "pick_up_date": "2026-05-08 05:41:48",
        "delivery_date": "2026-05-08 05:41:48",
        "delivered_date": null,
        "transaction_date": null,
        "user_transaction": 50,
        "price_packet": 50,
        "shipping_cost": 10,
        "is_paid_cash": 0,
        "is_return_packet": 0,
        "status_packet": 1
    }
}
```
Response Body (Failed, 404) :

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
## PATCH Packet Update has been Delivered

Endpoint: PATCH /api/courier/delivered

Request Header:
- TOKEN_API_KEY: token

Request Body:
```json
    "id"        : packet id
```

Response Body (Success):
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
        "delivery_courier": "BBB",
        "seller_id": 0,
        "photo_packet_label": "http://localhost:8000/images/2026050805414876238773-48b4-4314-9795-db9c0b33dc75.webp",
        "packet_area_code": null,
        "pick_up_date": "2026-05-08 05:41:48",
        "delivery_date": "2026-05-08 05:41:48",
        "delivered_date": "2026-05-08 05:41:48",
        "transaction_date": null,
        "user_transaction": 50,
        "price_packet": 50,
        "shipping_cost": 10,
        "is_paid_cash": 0,
        "is_return_packet": 0,
        "status_packet": 2
    }
}
```
Response Body (Failed, 404) :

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

## GET Transactions

Endpoint : GET /api/courier/transaction/{initial}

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

## Logout Courier

Endpoint : DELETE /api/auth/courier/logout

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "You have successfully logged out.",
    "data": null
}
```
Response Body (Failed, 401) :

```json
{
    "header": {
        "statusCode": 401,
        "responseType": "application/json"
    },
    "message": "Unauthorized",
    "data": null
}
```
