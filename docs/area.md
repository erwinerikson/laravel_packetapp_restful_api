# Area API Spec
### (in user access)

## Create Area

Endpoint : POST /api/areas

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Request Body :

```json
{
  "areaCode" : "AAA",
  "region" : "Region"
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
        "area_code": "AAA",
        "region": "Region"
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
        "area_code": [
            "The area code field is required."
        ]
    },
    "data": null
}
```

## Update Area

Endpoint : PUT /api/areas/{area_code}

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Request Body :

```json
{
  "region" : "New Region"   // Required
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
        "area_code": "AAA",
        "region": "New Region"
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
        "area_code": [
            "The area code not found."
        ]
    },
    "data": null
}
```

## Get Area

Endpoint : GET /api/areas/{area_code}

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
        "area_code": "AAA",
        "region": "Region"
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
        "area_code": [
            "The area code not found."
        ]
    },
    "data": null
}
```

## Search Area

Endpoint : GET /api/areas

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Request Params:

```json
{
    "area_code": "BBB",
    "region": "Region"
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
            "area_code": "AAA",
            "region": "Region",
            "created_at": "2026-05-07 06:23:48",
            "updated_at": "2026-05-07 06:38:52"
        }
    ],
    "first_page_url": "http://127.0.0.1:8000/api/areas?page=1",
    "from": 1,
    "last_page": 1,
    "last_page_url": "http://127.0.0.1:8000/api/areas?page=1",
    "links": [
        {
            "url": null,
            "label": "&laquo; Previous",
            "page": null,
            "active": false
        },
        {
            "url": "http://127.0.0.1:8000/api/areas?page=1",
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
    "path": "http://127.0.0.1:8000/api/areas",
    "per_page": 10,
    "prev_page_url": null,
    "to": 1,
    "total": 1
}
```

Response Body (Not Found, 404) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Success",
    "current_page": 1,
    "data": [],
    "first_page_url": "http://127.0.0.1:8000/api/areas?page=1",
    "from": null,
    "last_page": 1,
    "last_page_url": "http://127.0.0.1:8000/api/areas?page=1",
    "links": [
        {
            "url": null,
            "label": "&laquo; Previous",
            "page": null,
            "active": false
        },
        {
            "url": "http://127.0.0.1:8000/api/areas?page=1",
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
    "path": "http://127.0.0.1:8000/api/areas",
    "per_page": 10,
    "prev_page_url": null,
    "to": null,
    "total": 0
}
```

## Remove Area

Endpoint : DELETE /api/areas/{area_code}

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Area successfully deleted.",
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
        "area_code": [
            "The area code not found."
        ]
    },
    "data": null
}
```


