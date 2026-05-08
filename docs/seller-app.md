# Seller Application API Spec
### (in seller access)

## Login Seller

Endpoint : POST /api/sellers/login

Request Body :

```json
{
  "username" : "seller",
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
    "message": "Success",
    "data": {
        "username": "seller",
        "name": "Seller",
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

## GET Packet Data based on Packet ID

Endpoint: GET /api/seller/packet/{id}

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
        "seller_id": 1,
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

Endpoint: GET /api/seller/pickup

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
            "seller_id": 1,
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
            "seller_id": 1,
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

Endpoint: GET /api/seller/delivery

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
            "seller_id": 1,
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
            "seller_id": 1,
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

Endpoint: GET /api/seller/delivered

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
            "seller_id": 1,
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
            "seller_id": 1,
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

Endpoint: GET /api/seller/cancel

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
            "seller_id": 1,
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
            "seller_id": 1,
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

## Logout Seller

Endpoint : DELETE /api/auth/seller/logout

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
