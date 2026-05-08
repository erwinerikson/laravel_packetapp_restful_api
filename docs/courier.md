# Courier API Spec
### (in user access)

## Create Courier

Endpoint : POST /api/couriers

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Request Body :

```json
{
  "initial" : "BBB",
  "username" : "courier",
  "password" : "test",
  "name" : "Courier",
  "address" : "Address",
  "phone" : "08122222222",
  "courier_area_code" : "AAA"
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
        "initial": "BBB",
        "username": "courier",
        "name": "Courier",
        "address": "Address",
        "phone": "08122222222",
        "courier_area_code": "AAA",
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
        "initial": [
            "The initial field is required."
        ]
    },
    "data": null
}
```

## Update Courier

Endpoint : PUT /api/couriers/{initial}

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Request Body :

```json
{
    "password" : "tested",          // put if only want to update password
    "name" : "New Courier",         // put if only want to update name
    "address" : "New Address",      // put if only want to update address
    "phone" : "0812333333",         // put if only want to update phone
    "courier_area_code" : "AAA",    // put if only want to update courier_area_code
    "is_active": 0                  // put if only want to update is_active | Choice only 0 or 1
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
        "initial": "BBB",
        "username": "courier",
        "name": "New Courier",
        "address": "New Address",
        "phone": "0812333333",
        "courier_area_code": "AAA",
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
        "initial": [
            "The initial not found."
        ]
    },
    "data": null
}
```

## Get Courier

Endpoint : GET /api/couriers/{initial}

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
        "initial": "BBB",
        "username": "courier",
        "name": "Courier",
        "address": "Address",
        "phone": "08122222222",
        "courier_area_code": "AAA",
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
        "initial": [
            "The initial not found."
        ]
    },
    "data": null
}
```

## Search (List) Courier

Endpoint : GET /api/couriers

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Request Params

```json
{
    "initial": "GAG",         // Optional
    "name" : "Name",          // Optional
    "address" : "Address",    // Optional
    "phone" : "0812222222",   // Optional
    "page" : 0,               // Optional | default 0
    "size" : 10               // Optional | default 10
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
            "initial": "BBB",
            "username": "courier",
            "password": "tested",
            "name": "New Courier",
            "address": "New Address",
            "phone": "0812333333",
            "courier_area_code": "AAA",
            "is_active": 0,
            "token": null,
            "created_at": "2026-05-07 06:23:48",
            "updated_at": "2026-05-07 06:38:52"
        },
        {
            "initial": "CCC",
            "username": "courier1",
            "password": "test",
            "name": "Courier 1",
            "address": "Address",
            "phone": "08122222223",
            "courier_area_code": "AAA",
            "is_active": 1,
            "token": null,
            "created_at": "2026-05-07 07:04:00",
            "updated_at": "2026-05-07 07:04:00"
        }
    ],
    "first_page_url": "http://127.0.0.1:8000/api/couriers?page=1",
    "from": 1,
    "last_page": 1,
    "last_page_url": "http://127.0.0.1:8000/api/couriers?page=1",
    "links": [
        {
            "url": null,
            "label": "&laquo; Previous",
            "page": null,
            "active": false
        },
        {
            "url": "http://127.0.0.1:8000/api/couriers?page=1",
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
    "path": "http://127.0.0.1:8000/api/couriers",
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
    "first_page_url": "http://127.0.0.1:8000/api/couriers?page=1",
    "from": null,
    "last_page": 1,
    "last_page_url": "http://127.0.0.1:8000/api/couriers?page=1",
    "links": [
        {
            "url": null,
            "label": "&laquo; Previous",
            "page": null,
            "active": false
        },
        {
            "url": "http://127.0.0.1:8000/api/couriers?page=1",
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
    "path": "http://127.0.0.1:8000/api/couriers",
    "per_page": 10,
    "prev_page_url": null,
    "to": null,
    "total": 0
}
```

## Remove Courier

Endpoint : DELETE /api/couriers/{initial}

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Courier successfully deleted.",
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
            "The initial not found."
        ]
    },
    "data": null
}
```



