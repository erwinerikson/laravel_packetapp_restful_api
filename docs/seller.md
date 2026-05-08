# Seller API Spec
### (in user access)

## Create Seller

Endpoint : POST /api/sellers

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Request Body :

```json
{
    "init_courier" : "BBB",           // Optional
    "username" : "seller",            // Required
    "password" : "test",              // Required
    "name" : "Seller",                // Required
    "address" : "Address",            // Optional
    "phone" : "08122222222",          // Optional
    "bank_name" : "Bank",             // Optional
    "bank_account" : "34512378",      // Optional
    "account_holder_name" : "Seller", // Optional
    "seller_area_code" : "AAA"        // Optional
}
```

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 201,
        "responseType": "application/json"
    },
    "message": "Success",
    "data": {
        "init_courier": "BBB",
        "username": "seller",
        "name": "Seller",
        "address": "Address",
        "phone": "08122222222",
        "bank_name": null,
        "bank_account": null,
        "account_holder_name": null,
        "seller_area_code": "AAA",
        "is_active": 1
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
        "username": [
            "The username field is required."
        ]
    },
    "data": null
}
```

## Update Seller

Endpoint : PUT /api/sellers/{id}

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Request Body :

```json
{
    "init_courier" : "BBB",             // put if only want to update init_courier
    "password" : "test",                // put if only want to update password
    "name" : "Seller",                  // put if only want to update name
    "address" : "Address",              // put if only want to update address
    "phone" : "08122222222",            // put if only want to update phone
    "bank_name" : "Bank",               // put if only want to update bank_name
    "bank_account" : "34512378",        // put if only want to update bank_account
    "account_holder_name" : "Seller",   // put if only want to update account_holder_name
    "seller_area_code" : "AAA",         // put if only want to update seller_area_code
    "is_active": 0                      // put if only want to update is_active | Choice only 0 or 1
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
        "init_courier": "BBB",
        "username": "seller1",
        "name": "Seller 1",
        "address": "Address",
        "phone": "08122222223",
        "bank_name": null,
        "bank_account": null,
        "account_holder_name": null,
        "seller_area_code": "AAA",
        "is_active": 0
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
            "Seller not found."
        ]
    },
    "data": null
}
```

## Get Seller

Endpoint : GET /api/seller/{id}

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
        "init_courier": "BBB",
        "username": "seller",
        "name": "Seller",
        "address": "Address",
        "phone": "08122222222",
        "bank_name": null,
        "bank_account": null,
        "account_holder_name": null,
        "seller_area_code": "AAA",
        "is_active": 1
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
            "Seller not found."
        ]
    },
    "data": null
}
```

## Search (List) Seller

Endpoint : GET /api/sellers

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Request Params

```json
{
    "init_courier": "BBB",              // Optional
    "name": "Seller",                   // Optional
    "address": "Address",               // Optional
    "phone": "08122222223",             // Optional
    "bank_name": "Bank",                // Optional
    "bank_account": "5438765",          // Optional
    "account_holder_name": "Seller",    // Optional
    "seller_area_code": "AAA",          // Optional
    "is_active": 0,                     // Optional
    "page" : 0,                         // Optional | default 0
    "size" : 10                         // Optional | default 10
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
            "id": 1,
            "init_courier": "BBB",
            "username": "seller",
            "password": "test",
            "name": "Seller",
            "address": "Address",
            "phone": "08122222222",
            "bank_name": null,
            "bank_account": null,
            "account_holder_name": null,
            "seller_area_code": "AAA",
            "is_active": 1,
            "token": null,
            "created_at": "2026-05-07 10:32:18",
            "updated_at": "2026-05-07 10:32:18"
        },
        {
            "id": 2,
            "init_courier": "BBB",
            "username": "seller1",
            "password": "test",
            "name": "Seller 1",
            "address": "Address",
            "phone": "08122222223",
            "bank_name": null,
            "bank_account": null,
            "account_holder_name": null,
            "seller_area_code": "AAA",
            "is_active": 0,
            "token": null,
            "created_at": "2026-05-07 11:01:35",
            "updated_at": "2026-05-07 11:10:16"
        }
    ],
    "first_page_url": "http://127.0.0.1:8000/api/sellers?page=1",
    "from": 1,
    "last_page": 1,
    "last_page_url": "http://127.0.0.1:8000/api/sellers?page=1",
    "links": [
        {
            "url": null,
            "label": "&laquo; Previous",
            "page": null,
            "active": false
        },
        {
            "url": "http://127.0.0.1:8000/api/sellers?page=1",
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
    "path": "http://127.0.0.1:8000/api/sellers",
    "per_page": 10,
    "prev_page_url": null,
    "to": 2,
    "total": 2
}
```
Response Body (Not Found) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Success",
    "current_page": 1,
    "data": [],
    "first_page_url": "http://127.0.0.1:8000/api/sellers?page=1",
    "from": null,
    "last_page": 1,
    "last_page_url": "http://127.0.0.1:8000/api/sellers?page=1",
    "links": [
        {
            "url": null,
            "label": "&laquo; Previous",
            "page": null,
            "active": false
        },
        {
            "url": "http://127.0.0.1:8000/api/sellers?page=1",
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
    "path": "http://127.0.0.1:8000/api/sellers",
    "per_page": 10,
    "prev_page_url": null,
    "to": null,
    "total": 0
}
```

## Remove Seller

Endpoint : DELETE /api/sellers/{id}

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Seller successfully deleted.",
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
            "Seller not found."
        ]
    },
    "data": null
}
```


