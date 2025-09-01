define({ "api": [
  {
    "type": "post",
    "url": "/mapi/user/wishList/add",
    "title": "Add to Wish list",
    "version": "0.1.0",
    "name": "Add_to_Wish_list",
    "group": "Account",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "product_id",
            "description": "<p>required</p>"
          }
        ]
      }
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n    \"data\": {\n        \"success\": \"Success: You have added <a href=\\\"http://mbk.lbatechnologies.com/product-equipment-1\\\">Product Equipment 1</a> to your <a href=\\\"http://mbk.lbatechnologies.com/wishlist\\\">wish list</a>!\",\n        \"total\": \"Wish List (2)\"\n    },\n    \"success\": true,\n    \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/user/wishlist.php",
    "groupTitle": "Account"
  },
  {
    "type": "post",
    "url": "/mapi/user/account/changepassword",
    "title": "Change User Password",
    "version": "0.1.0",
    "name": "Change_Password",
    "group": "Account",
    "header": {
      "fields": {
        "Header": [
          {
            "group": "Header",
            "type": "String",
            "optional": false,
            "field": "Authorization",
            "description": "<p>Bearer token value.</p>"
          }
        ]
      }
    },
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "Object",
            "optional": false,
            "field": "body",
            "description": ""
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "body.oldpassword",
            "description": ""
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "body.password",
            "description": ""
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "body.confirm",
            "description": ""
          }
        ]
      },
      "examples": [
        {
          "title": "Request-Example:",
          "content": "{ \"oldpassword\"\t: \"admin\",\n   \"password\"    : \"admin\", \n   \"confirm\"\t\t: \"admin\" \n}",
          "type": "Object"
        }
      ]
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": " HTTP/1.1 200 OK\n{\n          \"customer_info\": null,\n          \"success\": true,\n          \"error\": null\n          }",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "String",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/user/account.php",
    "groupTitle": "Account"
  },
  {
    "type": "post",
    "url": "/mapi/user/account/editProfile",
    "title": "Edit User Profile",
    "version": "0.1.0",
    "name": "Edit_User_Profile",
    "group": "Account",
    "header": {
      "fields": {
        "Header": [
          {
            "group": "Header",
            "type": "String",
            "optional": false,
            "field": "Authorization",
            "description": "<p>Bearer token value.</p>"
          }
        ]
      }
    },
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "firstname",
            "description": "<p>required</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "email",
            "description": "<p>required</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "address",
            "description": "<p>required</p>"
          }
        ]
      }
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n * {\n\t\"success\": true,\n\t\"data\": {\n             \"message\",\"Password changed successfully!\"\n         }\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/user/account.php",
    "groupTitle": "Account"
  },
  {
    "type": "post",
    "url": "/mapi/user/account/forgotten",
    "title": "Forget User Password",
    "version": "0.1.0",
    "name": "Forget_User_Password",
    "group": "Account",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "Object",
            "optional": false,
            "field": "body",
            "description": ""
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "body.email",
            "description": ""
          }
        ]
      },
      "examples": [
        {
          "title": "Request-Example:",
          "content": "    {  \n\t    \"email\"\t: \"admin@gmail.com\"  \n    }",
          "type": "Object"
        }
      ]
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n {\n  \"success\": true,\n  \"error\": null,\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "String",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/user/account.php",
    "groupTitle": "Account"
  },
  {
    "type": "post",
    "url": "/mapi/user/account/logout",
    "title": "User Logout",
    "version": "0.1.0",
    "name": "Logout",
    "group": "Account",
    "header": {
      "fields": {
        "Header": [
          {
            "group": "Header",
            "type": "String",
            "optional": false,
            "field": "Authorization",
            "description": "<p>Bearer token value.</p>"
          }
        ]
      }
    },
    "success": {
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Number",
            "optional": false,
            "field": "success",
            "description": "<p>1: Success, 0: Fail.</p>"
          },
          {
            "group": "Success 200",
            "type": "Array",
            "optional": false,
            "field": "error",
            "description": "<p>List error messages.</p>"
          },
          {
            "group": "Success 200",
            "type": "Array",
            "optional": false,
            "field": "data",
            "description": "<p>[].</p>"
          }
        ]
      }
    },
    "filename": "./mapi/controller/user/account.php",
    "groupTitle": "Account"
  },
  {
    "type": "post",
    "url": "/mapi/user/detail",
    "title": "Order Detail",
    "version": "0.1.0",
    "name": "Order_Detail",
    "group": "Account",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "order_id",
            "description": "<p>required</p>"
          }
        ]
      }
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n  \"data\": {\n      \"order_id\": \"14\",\n      \"date_added\": \"08pm30UTC_f2020Tue, 08 Sep 2020 15:04:39 +000009pm30_39032020Tue, 08 Sep 2020 15:04:39 +000030\",\n      \"payment_address\": \"Umer Javed<br />Avaque trust complex F-5/1 Islamabad<br />Ras al Khaimah<br />United Arab Emirates\",\n      \"payment_method\": \"Cash On Delivery\",\n      \"shipping_address\": \"Umer Javed<br />Avaque trust complex F-5/1 Islamabad<br />Ras al Khaimah<br />United Arab Emirates\",\n      \"shipping_method\": \"Flat Shipping Rate\",\n      \"products\": [\n          {\n              \"name\": \"Product Equipment 2\",\n              \"model\": \"testing\",\n              \"option\": [],\n              \"quantity\": \"1\",\n              \"price\": \"AED 500\",\n              \"total\": \"AED 500\"\n          },\n          {\n              \"name\": \"Product Equipment 6\",\n              \"model\": \"testing\",\n              \"option\": [],\n              \"quantity\": \"1\",\n              \"price\": \"AED 500\",\n              \"total\": \"AED 500\"\n          }\n      ],\n      \"totals\": [\n          {\n              \"title\": \"Sub-Total\",\n              \"text\": \"AED 1thousand_point000\"\n          },\n          {\n              \"title\": \"VAT 5% Charges\",\n              \"text\": \"AED 50\"\n          },\n          {\n              \"title\": \"Flat Shipping Rate\",\n              \"text\": \"AED 250\"\n          },\n          {\n              \"title\": \"Total\",\n              \"text\": \"AED 1thousand_point300\"\n          }\n      ],\n      \"comment\": \"\",\n      \"histories\": [\n          {\n              \"date_added\": \"08pm30UTC_f2020Tue, 08 Sep 2020 15:04:43 +000009pm30_43032020Tue, 08 Sep 2020 15:04:43 +000030\",\n              \"status\": \"Order under process\",\n              \"comment\": \"\"\n          }\n      ]\n  },\n \"success\": true,\n \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/user/order.php",
    "groupTitle": "Account"
  },
  {
    "type": "post",
    "url": "/mapi/user/payment",
    "title": "Payment History",
    "version": "0.1.0",
    "name": "Payment_History",
    "group": "Account",
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n   \"payments\": [\n       {\n           \"order_id\": \"14\",\n           \"payment_method\": \"Cash On Delivery\",\n           \"date_added\": \"08 Sep 2020\",\n           \"total\": \"AED 1thousand_point300\"\n       }\n   ],\n   \"success\": true,\n   \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/user/payment.php",
    "groupTitle": "Account"
  },
  {
    "type": "post",
    "url": "/mapi/user/wishList/remove",
    "title": "Remove from Wish list",
    "version": "0.1.0",
    "name": "Remove_from_Wish_list",
    "group": "Account",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "remove",
            "description": "<p>required</p>"
          }
        ]
      }
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n    \"data\": null,\n    \"success\": true,\n    \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/user/wishlist.php",
    "groupTitle": "Account"
  },
  {
    "type": "post",
    "url": "/mapi/user/account/login",
    "title": "User Login",
    "version": "0.1.0",
    "name": "User_Login",
    "group": "Account",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "email",
            "description": "<p>Required</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "password",
            "description": "<p>Required</p>"
          }
        ]
      },
      "examples": [
        {
          "title": "Request-Example:",
          "content": "[{\n   \"email\"\t: \"umar@lbatechnologies.com\",\n   \"password\": \"Spiralclick\"\n}]",
          "type": "array"
        }
      ]
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n          \"customer_info\": {\n          \"customer_id\": \"68\",\n          \"customer_group_id\": \"1\",\n          \"store_id\": \"0\",\n          \"language_id\": \"1\",\n          \"firstname\": \"Umer\",\n          \"lastname\": \"\",\n          \"email\": \"umar@lbatechnologies.com\",\n          \"telephone\": \"312312321\",\n          \"address\": \"Dubai, UAE\",\n          \"fax\": \"\",\n          \"password\": \"b8482599559a6ee95c482338ed153b2df2b17943\",\n          \"salt\": \"lKT1OiT5Q\",\n          \"cart\": null,\n          \"wishlist\": null,\n          \"newsletter\": \"0\",\n          \"address_id\": \"78\",\n          \"custom_field\": \"[]\",\n          \"ip\": \"182.191.123.199\",\n          \"status\": \"1\",\n          \"safe\": \"0\",\n          \"token\": \"eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJtYmtfYXBwX2FwaV9pc3MwMDkiLCJhdWQiOiJtYmtfYXBwX2FwaV9hdWQwMDkiLCJpYXQiOjE2MDAwNjU4NTgsIm5iZiI6MTYwMDA2NTg1OSwiZXhwIjoxMjM0NTY5NDg3NzIwMTc5LCJkYXRhIjp7ImN1c3RvbWVyX2lkIjoiNjgiLCJjdXN0b21lcl9ncm91cF9pZCI6IjEiLCJzdG9yZV9pZCI6IjAiLCJsYW5ndWFnZV9pZCI6IjEiLCJmaXJzdG5hbWUiOiJVbWVyIiwibGFzdG5hbWUiOiIiLCJlbWFpbCI6InVtYXJAbGJhdGVjaG5vbG9naWVzLmNvbSIsInRlbGVwaG9uZSI6IjMxMjMxMjMyMSIsImFkZHJlc3MiOiJEdWJhaSwgVUFFIiwiZmF4IjoiIiwicGFzc3dvcmQiOiJiODQ4MjU5OTU1OWE2ZWU5NWM0ODIzMzhlZDE1M2IyZGYyYjE3OTQzIiwic2FsdCI6ImxLVDFPaVQ1USIsImNhcnQiOm51bGwsIndpc2hsaXN0IjpudWxsLCJuZXdzbGV0dGVyIjoiMCIsImFkZHJlc3NfaWQiOiI3OCIsImN1c3RvbV9maWVsZCI6IltdIiwiaXAiOiIxODIuMTkxLjEyMy4xOTkiLCJzdGF0dXMiOiIxIiwic2FmZSI6IjAiLCJ0b2tlbiI6IiIsImNvZGUiOiIiLCJkYXRlX2FkZGVkIjoiMjAyMC0wOS0wNyAxNjo0NDoyMyIsInR5cGUiOiIxIn19.V4Mg1blUBEkxzdMzi8tGDF5_h3IxA6vyRPCeQdF8Tm0\",\n          \"code\": \"\",\n          \"date_added\": \"2020-09-07 16:44:23\",\n          \"type\": \"1\"\n          },\n          \"success\": true,\n          \"error\": null\n          }",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/user/account.php",
    "groupTitle": "Account"
  },
  {
    "type": "post",
    "url": "/mapi/user/order",
    "title": "Orders",
    "version": "0.1.0",
    "name": "User_Orders",
    "group": "Account",
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n  \"orders\": [\n      {\n          \"order_id\": \"14\",\n          \"name\": \"Umer \",\n          \"status\": \"Order under process\",\n          \"date_added\": \"08pm30UTC_f2020Tue, 08 Sep 2020 15:04:39 +000009pm30_39032020Tue, 08 Sep 2020 15:04:39 +000030\",\n          \"products\": 2,\n          \"total\": \"AED 1thousand_point300\"\n      }\n  ],\n  \"success\": true,\n  \"error\": null\n          }",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/user/order.php",
    "groupTitle": "Account"
  },
  {
    "type": "post",
    "url": "/mapi/user/account/tempregister",
    "title": "User Temporary Registration",
    "version": "0.1.0",
    "name": "User_Temporary_Registration",
    "group": "Account",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "Object",
            "optional": false,
            "field": "body",
            "description": ""
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "body.firstname",
            "description": ""
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "body.address",
            "description": ""
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "body.email",
            "description": ""
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "body.password",
            "description": ""
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "body.confirm",
            "description": ""
          }
        ]
      },
      "examples": [
        {
          "title": "Request-Example:",
          "content": "{\n   \"firstname\"   : \"umar\",\n   \"address\"     : \"test my address\"\n   \"email\"\t    : \"umar@lbatechnologies.com\",\n   \"password\"    : \"Spiralclick\" \n   \"confirm\"     : \"Spiralclick\"\n}",
          "type": "Object"
        }
      ]
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "HTTP/1.1 200 OK\n      {\n      \"customer_info\": {\n      \"temp_customer_id\": \"11\",\n      \"temp_customer_email\": \"nauman@lbatechnologies.com\"\n      },\n      \"success\": true,\n      \"error\": null\n      }",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "String",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/user/account.php",
    "groupTitle": "Account"
  },
  {
    "type": "post",
    "url": "/mapi/user/wishList",
    "title": "Wishlist",
    "version": "0.1.0",
    "name": "Wishlist",
    "group": "Account",
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n    \"data\": {\n        \"products\": [\n            {\n                \"product_id\": \"678\",\n                \"thumb\": \"http://mbk.lbatechnologies.com/image/catalog/products/shop-product-1.png\",\n                \"name\": \"Product Equipment 11\",\n                \"description\": \"Product Description\\r\\n                    Sed ut perspiciatis unde omnis iste natus error sit volupta..\",\n                \"model\": \"testing\",\n                \"stock\": true,\n                \"price\": \"AED 500\",\n                \"special\": false\n            }\n        ],\n        \"total\": \"3\"\n    },\n    \"success\": true,\n    \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/user/wishlist.php",
    "groupTitle": "Account"
  },
  {
    "type": "post",
    "url": "/mapi/blog/blog/detail",
    "title": "Blog Detail",
    "version": "0.1.0",
    "name": "Api_Blog_Detail",
    "group": "Blogs",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "blog_id",
            "description": "<p>Required</p>"
          }
        ]
      },
      "examples": [
        {
          "title": "Request-Example:",
          "content": "[{\n   \"blog_id\"\t: \"39\" \n}]",
          "type": "array"
        }
      ]
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n    \"data\": {\n        \"title\": \"LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPISCING ELIT. DUIS EX SAPIEN, INTERDUM AC VIVERRA VEL, IMPERDIET ET EROS. 39\",\n        \"description\": \"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis ex sapien, interdum ac viverra vel, imperdiet et eros. In hac habitasse platea dictumst. Aenean gravida, leo id iaculis luctus, sapien lectus gravida lorem, sed iaculis neque enim nec ex. Nulla tempus consectetur ligula vitae luctus. Vestibulum posuere aliquet hendrerit. Vivamus sagittis orci a vehicula semper. Fusce imperdiet neque et mattis elementum. Aliquam placerat purus in nulla vulputate, a malesuada justo lobortis. Suspendisse venenatis posuere magna, in feugiat ex pellentesque vitae. Aenean sit amet rutrum mi, in egestas quam. Etiam justo metus, vulputate ac convallis ac, feugiat in neque.Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Sed sed purus vel ipsum elementum facilisis at in nunc. Mauris efficitur lectus quis dui porta auctor. Fusce vel justo metus. Duis eu gravida enim. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam nec risus porttitor, tincidunt nisi non, blandit nunc. Vestibulum vel tincidunt ligula, eget ultrices diam. Phasellus tempor mauris vitae facilisis varius. Donec bibendum consequat alesuada. Proin in odio tincidunt, euismod tellus in, aliquam eros. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Nullam at dolor tempor, ultricies eros sit amet, vehicula quam.Nam elementum ipsum velit, non consequat leo cursus eget. Quisque aliquam interdum sapien, ac tincidunt sem varius quis. Fusce tristique suscipit elit sed lobortis. Pellentesque eget dictum ex. Donec id nulla fermentum, accumsan sem quis, pulvinar neque. Vestibulum placerat consequat sem sed tincidunt. Etiam sit amet ante aliquet, auctor lorem sed, cursus dolor. Nulla facilisi. Maecenas lacinia sapien suscipit luctus efficitur. Etiam lacinia facilisis diam non ultricies. Quisque non tincidunt urna, sed euismod purus. Proin orci nibh, vestibulum ac aliquam sit amet, facilisis eget lectus. Nullam quis dictum eros, ac sagittis nisi. Vivamus porttitor felis nibh, vel ornare felis congue id. Nam tempus hendrerit magna vitae luctus.\",\n        \"author\": \"\",\n        \"date\": \"12 May 2020\",\n        \"banner_image\": \"http://mbk.lbatechnologies.com/image/catalog/blogs/article-banner.png\",\n        \"related_blogs\": [\n            {\n                \"blog_id\": \"42\",\n                \"title\": \"LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPISCING ELIT. DUIS EX SAPIEN, INTERDUM AC VIVERRA VEL, IMPERDIET ET EROS. 42\",\n                \"image\": \"http://mbk.lbatechnologies.com/image/catalog/blogs/lifestyle-1.png\",\n                \"date\": \"May 12, 2020\",\n                \"description\": \"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis ex sapien, interdum ac viverra vel, imperdiet et eros. In hac habitasse platea dictumst. Aenean gravida, leo id iaculis luctus, sapien lectus gravida lorem, sed iaculis neque enim nec ex. Nulla\"\n            }\n        ],\n        \"share\": \"http://mbk.lbatechnologies.com/lorem-ipsum-dolor-sit-amet-consectetur-adipiscing-elit-duis-ex-sapien-interdum-ac-viverra-vel-imperdiet-et-eros-39\"\n    },\n    \"success\": true\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          }
        ]
      }
    },
    "error": {
      "examples": [
        {
          "title": "Error-Response:",
          "content": "    HTTP/1.1 404 Not Found\n{\n\"data\": null,\n \"success\": false\n }",
          "type": "json"
        }
      ]
    },
    "filename": "./mapi/controller/blog/blog.php",
    "groupTitle": "Blogs"
  },
  {
    "type": "post",
    "url": "/mapi/blog/blog/all",
    "title": "Blogs",
    "version": "0.1.0",
    "name": "Blogs_Listing",
    "group": "Blogs",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "category_id",
            "description": "<p>Optional</p>"
          },
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "page",
            "description": "<p>Optional</p>"
          }
        ]
      },
      "examples": [
        {
          "title": "Request-Example:",
          "content": "[{\n   \"category_id\"\t: \"13\" \n   \"page\"\t: \"1\" \n}]",
          "type": "array"
        }
      ]
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "HTTP/1.1 200 OK\n {\n\"data\": {\n    \"blogs\": [\n        {\n            \"blog_id\": \"24\",\n            \"title\": \"LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPISCING ELIT. DUIS EX SAPIEN, INTERDUM AC VIVERRA VEL, IMPERDIET ET EROS. 24\",\n            \"description\": \"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis ex sapien, interdum ac viverra vel, imperdiet et eros. In hac habitasse platea dictumst. Aenean gravida, leo id iaculis luctus, sapien lectus gravida lorem, sed iaculis neque enim nec ex. Nulla\",\n            \"date\": \"May 12, 2020\",\n            \"image\": \"http://mbk.lbatechnologies.com/image/catalog/blogs/lifestyle-1.png\"\n        },\n        {\n            \"blog_id\": \"25\",\n            \"title\": \"LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPISCING ELIT. DUIS EX SAPIEN, INTERDUM AC VIVERRA VEL, IMPERDIET ET EROS. 25\",\n            \"description\": \"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis ex sapien, interdum ac viverra vel, imperdiet et eros. In hac habitasse platea dictumst. Aenean gravida, leo id iaculis luctus, sapien lectus gravida lorem, sed iaculis neque enim nec ex. Nulla\",\n            \"date\": \"May 12, 2020\",\n            \"image\": \"http://mbk.lbatechnologies.com/image/catalog/blogs/lifestyle-1.png\"\n        }\n        \n    ],\n    \"categories\": [\n        {\n            \"category_id\": \"12\",\n            \"name\": \"Fitness\"\n        },\n        {\n            \"category_id\": \"13\",\n            \"name\": \"Fun\"\n        }\n    ],\n    \"page\": 1\n},\n\"success\": true\n * }",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/blog/blog.php",
    "groupTitle": "Blogs"
  },
  {
    "type": "post",
    "url": "/mapi/checkout/cart/edit",
    "title": "Edit Cart",
    "version": "0.1.0",
    "name": "Api_Edit_Cart",
    "group": "Cart",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "Array",
            "optional": false,
            "field": "quantity[cart_id]",
            "description": "<p>Required (cart_id will be the key in quantity array)</p>"
          }
        ]
      },
      "examples": [
        {
          "title": "Request-Example:",
          "content": "[{\n   \"quantity[472]\"\t: \"2\" \n}]",
          "type": "array"
        }
      ]
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": " HTTP/1.1 200 OK\n{\n   \"data\": null,\n   \"success\": true\n   \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "null",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/checkout/cart.php",
    "groupTitle": "Cart"
  },
  {
    "type": "post",
    "url": "/mapi/checkout/cart/remove",
    "title": "Remove from Cart",
    "version": "0.1.0",
    "name": "Api_Remove_Cart",
    "group": "Cart",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "cart_id",
            "description": "<p>Required</p>"
          }
        ]
      },
      "examples": [
        {
          "title": "Request-Example:",
          "content": "[{\n   \"cart_id\"\t: \"472\" \n}]",
          "type": "array"
        }
      ]
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": " HTTP/1.1 200 OK\n{\n   \"data\": {\n       \"success\": \"Success: You have modified your shopping cart!\"\n   },\n   \"success\": true\n   \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/checkout/cart.php",
    "groupTitle": "Cart"
  },
  {
    "type": "post",
    "url": "/mapi/checkoout/cart/add",
    "title": "Add to Cart",
    "version": "0.1.0",
    "name": "Api_add_to_cart",
    "group": "Cart",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "product_id",
            "description": "<p>Required</p>"
          },
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "quantity",
            "description": "<p>Optional</p>"
          },
          {
            "group": "Parameter",
            "type": "Array",
            "optional": false,
            "field": "option[]",
            "description": "<p>Required if a product have mandatory options to select</p>"
          }
        ]
      },
      "examples": [
        {
          "title": "Request-Example:",
          "content": "[{\n   \"product_id\"\t: \"39\" \n   \"quantity\"\t: \"1\" \n   \"option[]\"\t: \"227\" \n}]",
          "type": "array"
        }
      ]
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": " HTTP/1.1 200 OK\n{\n      \"data\": {\n          \"videos\": [\n              {\n              \"training_video_id\": \"38\",\n              \"title\": \"lorem Ispum 1 - 38\",\n             \"vimeo_id\": \"238573128\",\n             \"duration\": null,\n             \"date\": \"Nov 30, -0001\",\n             \"image\": \"http://mbk.lbatechnologies.com/image/catalog/videos/video-library-1.png\"\n          }\n         \n         ],\n         \"categories\": [\n             {\n                 \"training_category_id\": 0,\n                 \"name\": \"All\"\n          }\n        ]\n     },\n     \"success\": true\n }",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": "<p>Note! If data[redirect]=true it means options are required so redirect to product detail screen</p>"
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "error",
            "optional": false,
            "field": "null",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/checkout/cart.php",
    "groupTitle": "Cart"
  },
  {
    "type": "post",
    "url": "/mapi/checkout/cart",
    "title": "Cart Details",
    "version": "0.1.0",
    "name": "Cart_Detail",
    "group": "Cart",
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "HTTP/1.1 200 OK\n{\n   \"data\": {\n       \"error\": \"\",\n       \"success\": \"\",\n       \"products\": [\n           {\n               \"cart_id\": \"470\",\n               \"thumb\": \"http://mbk.lbatechnologies.com/image/catalog/products/shop-product-1.png\",\n               \"name\": \"Product Equipment 9\",\n               \"option\": [],\n               \"quantity\": \"1\",\n               \"stock\": true,\n               \"price\": \"AED 500\",\n               \"total\": \"AED 500\"\n           }\n       ],\n       \"totals\": [\n           {\n               \"title\": \"text_sub_total\",\n               \"class\": \"text_sub_total\",\n               \"text\": \"AED 500\"\n           },\n           {\n               \"title\": \"text_total\",\n               \"class\": \"text_total\",\n               \"text\": \"AED 500\"\n           }\n       ]\n   },\n   \"success\": true\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/checkout/cart.php",
    "groupTitle": "Cart"
  },
  {
    "type": "post",
    "url": "/mapi/checkout/payment/address",
    "title": "Payment Addresses Get",
    "version": "0.1.0",
    "name": "Payment_Addresses",
    "group": "Checkout",
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n    \"data\": {\n        \"address_id\": \"80\",\n        \"addresses\": {\n            \"80\": {\n                \"address_id\": \"80\",\n                \"firstname\": \"umer\",\n                \"lastname\": \"javed\",\n                \"company\": \"\",\n                \"address_1\": \"testing address 1\",\n                \"address_2\": \"testing address 2\",\n                \"postcode\": \"123\",\n                \"city\": \"testing\",\n                \"zone_id\": \"3506\",\n                \"zone\": \"Abu Dhabi\",\n                \"zone_code\": \"ADH\",\n                \"country_id\": \"221\",\n                \"country\": \"United Arab Emirates\",\n                \"iso_code_2\": \"AE\",\n                \"iso_code_3\": \"ARE\",\n                \"address_format\": \"\",\n                \"custom_field\": null\n             }\n        },\n        \"country_id\": \"221\",\n        \"zone_id\": \"3560\",\n        \"countries\": [\n            {\n                \"country_id\": \"244\",\n                \"name\": \"Aaland Islands\",\n                \"iso_code_2\": \"AX\",\n                \"iso_code_3\": \"ALA\",\n                \"address_format\": \"\",\n                \"postcode_required\": \"0\",\n                \"status\": \"1\"\n            }\n\n        ],\n        \"zones\": [\n            {\n                \"zone_id\": \"3506\",\n                \"country_id\": \"221\",\n                \"name\": \"Abu Dhabi\",\n                \"code\": \"ADH\",\n                \"status\": \"1\"\n            }\n        ]\n    },\n    \"success\": true,\n    \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/checkout/payment.php",
    "groupTitle": "Checkout"
  },
  {
    "type": "post",
    "url": "/mapi/checkout/register",
    "title": "Registration Form",
    "version": "0.1.0",
    "name": "Register",
    "group": "Checkout",
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n    \"data\": {\n        \"country_id\": \"221\",  //Deafault Country Id\n        \"countries\": [\n            {\n                \"country_id\": \"244\",\n                \"name\": \"Aaland Islands\",\n                \"iso_code_2\": \"AX\",\n                \"iso_code_3\": \"ALA\",\n                \"address_format\": \"\",\n                \"postcode_required\": \"0\",\n                \"status\": \"1\"\n            },\n            {\n                \"country_id\": \"221\",\n                \"name\": \"United Arab Emirates\",\n                \"iso_code_2\": \"AE\",\n                \"iso_code_3\": \"ARE\",\n                \"address_format\": \"\",\n                \"postcode_required\": \"0\",\n                \"status\": \"1\"\n            }\n        ],\n        \"zones\": [\n            {\n                \"zone_id\": \"3506\",\n                \"country_id\": \"221\",\n                \"name\": \"Abu Dhabi\",\n                \"code\": \"ADH\",\n                \"status\": \"1\"\n            }, \n            {\n                \"zone_id\": \"3509\",\n                \"country_id\": \"221\",\n                \"name\": \"Sharjah\",\n                \"code\": \"SH\",\n                \"status\": \"1\"\n            }\n        ]\n    },\n    \"success\": true,\n    \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/checkout/register.php",
    "groupTitle": "Checkout"
  },
  {
    "type": "post",
    "url": "/mapi/checkout/register",
    "title": "Registration Submit",
    "version": "0.1.0",
    "name": "Registration_Submit",
    "group": "Checkout",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "firstname",
            "description": "<p>Required</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "lastname",
            "description": "<p>Optional</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "email",
            "description": "<p>Required</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "telephone",
            "description": "<p>Required</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "password",
            "description": "<p>Required</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "confirm",
            "description": "<p>Required</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "address_1",
            "description": "<p>Required</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "address_2",
            "description": "<p>Optional</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "postcode",
            "description": "<p>Optional</p>"
          },
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "country_id",
            "description": "<p>required</p>"
          },
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "zone_id",
            "description": "<p>required</p>"
          }
        ]
      }
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n   \"data\": {\n       \"token\": \"eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJtYmtfYXBwX2FwaV9pc3MwMDkiLCJhdWQiOiJtYmtfYXBwX2FwaV9hdWQwMDkiLCJpYXQiOjE2MDAxNTI3MzksIm5iZiI6MTYwMDE1Mjc0MCwiZXhwIjoxMjM0NTY5NDg3ODA3MDYwLCJkYXRhIjp7ImN1c3RvbWVyX2lkIjoiNzEiLCJjdXN0b21lcl9ncm91cF9pZCI6IjEiLCJzdG9yZV9pZCI6IjAiLCJsYW5ndWFnZV9pZCI6IjEiLCJmaXJzdG5hbWUiOiJ1bWVyIiwibGFzdG5hbWUiOiJqYXZlZCIsImVtYWlsIjoibmF1bWFuQGxiYXRlY2hub2xvZ2llcy5jb20iLCJ0ZWxlcGhvbmUiOiIxMjM0NTU2NyIsImFkZHJlc3MiOiIiLCJmYXgiOiIiLCJwYXNzd29yZCI6ImNlNDk1OTY2Y2IyYTQ5Mjc3ZDk2YTIyNWExNGY4MGU0NTg2YmI5ZWQiLCJzYWx0IjoiNm96TDdMWHhGIiwiY2FydCI6bnVsbCwid2lzaGxpc3QiOm51bGwsIm5ld3NsZXR0ZXIiOiIwIiwiYWRkcmVzc19pZCI6IjgwIiwiY3VzdG9tX2ZpZWxkIjoiIiwiaXAiOiIxODIuMTkxLjEyMy4yMDAiLCJzdGF0dXMiOiIxIiwic2FmZSI6IjAiLCJ0b2tlbiI6IiIsImNvZGUiOiIiLCJkYXRlX2FkZGVkIjoiMjAyMC0wOS0xNSAxMDo1MjoxOSIsInR5cGUiOiIwIn19.Yh2YI-f0bazwvBwQa99hfxE1qEQ0EqRzF68_U414ib8\"\n   },\n   \"success\": true,\n   \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/checkout/register.php",
    "groupTitle": "Checkout"
  },
  {
    "type": "post",
    "url": "/mapi/checkout/payment/save_address",
    "title": "Payment Address Save",
    "version": "0.1.0",
    "name": "Save_Payment_Address",
    "group": "Checkout",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "payment_address",
            "description": "<p>Optional -- If user want to select from existing addresses then send payment_address=existing</p>"
          },
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "address_id",
            "description": "<p>Optional -- It is 'Required' in case if user selects address from the existing addresses</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "firstname",
            "description": "<p>Required</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "lastname",
            "description": "<p>Optional</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "address_1",
            "description": "<p>Required</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "address_2",
            "description": "<p>Optional</p>"
          },
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "country_id",
            "description": "<p>required</p>"
          },
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "zone_id",
            "description": "<p>required</p>"
          }
        ]
      }
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n   \"data\": null,\n   \"success\": true,\n   \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/checkout/payment.php",
    "groupTitle": "Checkout"
  },
  {
    "type": "post",
    "url": "/mapi/checkout/shipping/save_address",
    "title": "Shipping Save Address",
    "version": "0.1.0",
    "name": "Save_Shipping_Address",
    "group": "Checkout",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "shipping_address",
            "description": "<p>Optional -- If user want to select from existing addresses then send shipping_address=existing</p>"
          },
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "address_id",
            "description": "<p>Optional -- It is 'Required' in case if user selects address from the existing addresses</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "firstname",
            "description": "<p>Required</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "lastname",
            "description": "<p>Optional</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "address_1",
            "description": "<p>Required</p>"
          },
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "address_2",
            "description": "<p>Optional</p>"
          },
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "country_id",
            "description": "<p>required</p>"
          },
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "zone_id",
            "description": "<p>required</p>"
          }
        ]
      }
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n   \"data\": null,\n   \"success\": true,\n   \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/checkout/shipping.php",
    "groupTitle": "Checkout"
  },
  {
    "type": "post",
    "url": "/mapi/checkout/shipping/save_method",
    "title": "Shipping Method Save",
    "version": "0.1.0",
    "name": "Save_Shipping_Method",
    "group": "Checkout",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "String",
            "optional": false,
            "field": "shipping_method",
            "description": "<p>Required</p>"
          }
        ]
      }
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n    \"data\": {\n        \"shipping_method\": {\n            \"code\": \"flat.flat\",\n            \"title\": \"Flat Shipping Rate\",\n            \"cost\": \"250\",\n            \"tax_class_id\": \"9\",\n            \"text\": \"AED 250\"\n        },\n        \"comment\": \"\"\n    },\n    \"success\": true,\n    \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/checkout/shipping.php",
    "groupTitle": "Checkout"
  },
  {
    "type": "post",
    "url": "/mapi/checkout/shipping/address",
    "title": "Shipping Get Addresses",
    "version": "0.1.0",
    "name": "Shipping_Addresses",
    "group": "Checkout",
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n    \"data\": {\n        \"address_id\": \"80\",\n        \"addresses\": {\n            \"80\": {\n                \"address_id\": \"80\",\n                \"firstname\": \"umer\",\n                \"lastname\": \"javed\",\n                \"company\": \"\",\n                \"address_1\": \"testing address 1\",\n                \"address_2\": \"testing address 2\",\n                \"postcode\": \"123\",\n                \"city\": \"testing\",\n                \"zone_id\": \"3506\",\n                \"zone\": \"Abu Dhabi\",\n                \"zone_code\": \"ADH\",\n                \"country_id\": \"221\",\n                \"country\": \"United Arab Emirates\",\n                \"iso_code_2\": \"AE\",\n                \"iso_code_3\": \"ARE\",\n                \"address_format\": \"\",\n                \"custom_field\": null\n             }\n        },\n        \"country_id\": \"221\",\n        \"countries\": [\n            {\n                \"country_id\": \"244\",\n                \"name\": \"Aaland Islands\",\n                \"iso_code_2\": \"AX\",\n                \"iso_code_3\": \"ALA\",\n                \"address_format\": \"\",\n                \"postcode_required\": \"0\",\n                \"status\": \"1\"\n            }\n\n        ],\n        \"zones\": [\n            {\n                \"zone_id\": \"3506\",\n                \"country_id\": \"221\",\n                \"name\": \"Abu Dhabi\",\n                \"code\": \"ADH\",\n                \"status\": \"1\"\n            }\n        ]\n    },\n    \"success\": true,\n    \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/checkout/shipping.php",
    "groupTitle": "Checkout"
  },
  {
    "type": "post",
    "url": "/mapi/checkout/shipping/methods",
    "title": "Shipping Methods Get",
    "version": "0.1.0",
    "name": "Shipping_Methods",
    "group": "Checkout",
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n    \"data\": {\n        \"shipping_methods\": {\n            \"flat\": {\n                \"title\": \"Flat Rate\",\n                \"quote\": {\n                    \"flat\": {\n                        \"code\": \"flat.flat\",\n                        \"title\": \"Flat Shipping Rate\",\n                        \"cost\": \"250\",\n                        \"tax_class_id\": \"9\",\n                        \"text\": \"AED 250\"\n                    }\n                },\n                \"sort_order\": \"1\",\n                \"error\": false\n            }\n        },\n        \"code\": \"\",\n        \"comment\": \"\"\n    },\n    \"success\": true,\n    \"error\": null\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "string",
            "optional": false,
            "field": "error",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/checkout/shipping.php",
    "groupTitle": "Checkout"
  },
  {
    "success": {
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "optional": false,
            "field": "varname1",
            "description": "<p>No type.</p>"
          },
          {
            "group": "Success 200",
            "type": "String",
            "optional": false,
            "field": "varname2",
            "description": "<p>With type.</p>"
          }
        ]
      }
    },
    "type": "",
    "url": "",
    "version": "0.0.0",
    "filename": "./doc/main.js",
    "group": "D:\\3 - Umer\\6- DBT-Projects\\mbk.lbatechnologies.com\\public_html\\doc\\main.js",
    "groupTitle": "D:\\3 - Umer\\6- DBT-Projects\\mbk.lbatechnologies.com\\public_html\\doc\\main.js",
    "name": ""
  },
  {
    "type": "post",
    "url": "/mapi/product/detail",
    "title": "Product Detail",
    "version": "0.1.0",
    "name": "Api_Product_Detail",
    "group": "Shop",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "product_id",
            "description": "<p>Required</p>"
          }
        ]
      },
      "examples": [
        {
          "title": "Request-Example:",
          "content": "[{\n   \"product_id\"\t: \"39\" \n}]",
          "type": "array"
        }
      ]
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n    \"data\": {\n        \"title\": \"Product Equipment 9\",\n        \"product_id\": 684,\n        \"description\": \"\\r\\n                    Product Description\\r\\n                    Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit  amet, consectetur, adipisci velit.\\r\\n                \\r\\n                \\r\\n                    Specifications\\r\\n                    \\r\\n                        \\r\\n                            Suspendisse sodales libero quis arcu ultrices, sed fringilla ex volutpat.\\r\\n                            Sed eleifend sapien sit amet interdum feugiat.\\r\\n                            Praesent ut velit malesuada, commodo diam et, ultricies erat.\\r\\n                            Vestibulum commodo lectus nec laoreet pulvinar.\\r\\n                            Mauris non neque consectetur, sagittis ligula eget, aliquet sapien.\\r\\n                        \\r\\n                    \\r\\n                \",\n        \"banner\": \"\",\n        \"stock\": true,\n        \"stock\": true,\n        \"thumb\": \"http://mbk.lbatechnologies.com/image/catalog/products/shop-product-1.png\",\n        \"images\": [\n            {\n                \"popup\": \"http://mbk.lbatechnologies.com/image/catalog/products/gallery3.jpg\",\n                \"thumb\": \"http://mbk.lbatechnologies.com/image/catalog/products/gallery3.jpg\"\n            },\n            {\n                \"popup\": \"http://mbk.lbatechnologies.com/image/catalog/products/gallery2.jpg\",\n                \"thumb\": \"http://mbk.lbatechnologies.com/image/catalog/products/gallery2.jpg\"\n            },\n            {\n                \"popup\": \"http://mbk.lbatechnologies.com/image/catalog/products/gallery1.jpg\",\n                \"thumb\": \"http://mbk.lbatechnologies.com/image/catalog/products/gallery1.jpg\"\n            }\n        ],\n        \"price\": \"AED 500\",\n        \"special\": false,\n        \"discounts\": [],\n        \"options\": [],\n        \"minimum\": \"1\",\n        \"share\": \"http://mbk.lbatechnologies.com/product-equipment-9\",\n        \"products\": [\n            {\n                \"product_id\": \"670\",\n                \"thumb\": \"http://mbk.lbatechnologies.com/image/catalog/products/shop-product-1.png\",\n                \"name\": \"Product Equipment 1\",\n                \"description\": \"Product Description\\r\\n                    Sed ut perspiciatis unde omnis iste natus error sit volupta..\",\n                \"price\": \"AED 500\",\n                \"special\": \"\",\n                \"options\": false,\n                \"stock\": true,\n                \"minimum\": \"1\"\n            }\n        ]\n    },\n    \"success\": true\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          }
        ]
      }
    },
    "error": {
      "examples": [
        {
          "title": "Error-Response:",
          "content": "    HTTP/1.1 404 Not Found\n{\n\"data\": null,\n \"success\": false\n }",
          "type": "json"
        }
      ]
    },
    "filename": "./mapi/controller/product/detail.php",
    "groupTitle": "Shop"
  },
  {
    "type": "post",
    "url": "/mapi/product/shop",
    "title": "Shop",
    "version": "0.1.0",
    "name": "Api_for_Shop_Screen",
    "group": "Shop",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "category_id",
            "description": "<p>Optional</p>"
          },
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "page",
            "description": "<p>Optional</p>"
          }
        ]
      },
      "examples": [
        {
          "title": "Request-Example:",
          "content": "[{\n   \"category_id\"\t: \"139\" \n   \"page\"\t: \"2\" \n}]",
          "type": "array"
        }
      ]
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n   \"data\": {\n       \"default_category\": {\n           \"category_id\": \"139\",\n           \"name\": \"Equipment\",\n           \"description\": \"Sed ut perspiciatis unde omnis iste natus error sit voluptatem\",\n           \"banner_image\": \"http://mbk.lbatechnologies.com/image/catalog/banners/video-library-5.png\"\n       },\n       \"categories\": [\n           {\n               \"category_id\": \"139\",\n               \"name\": \"Equipment\"\n           }\n       ],\n       \"products\": [\n           {\n               \"product_id\": \"683\",\n               \"thumb\": \"http://mbk.lbatechnologies.com/image/catalog/products/shop-product-1.png\",\n               \"name\": \"Product Equipment 16\",\n               \"description\": \"Product Description\\r\\n                    Sed ut perspiciatis unde omnis iste natus error sit volupta..\",\n               \"price\": \"<span>AED</span> 500\",\n               \"special\": false,\n               \"options\": false,\n               \"minimum\": \"1\",\n               \"rating\": 0\n           }\n       ],\n       \"product_total\": \"16\",\n       \"page\": \"2\"\n   },\n   \"success\": true\n}",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/product/shop.php",
    "groupTitle": "Shop"
  },
  {
    "type": "post",
    "url": "/mapi/training/videos",
    "title": "Videos Library",
    "version": "0.1.0",
    "name": "Videos_Library",
    "group": "Training_Videos",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "body.training_category_id",
            "description": "<p>Optional</p>"
          },
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "body.page",
            "description": "<p>Optional</p>"
          }
        ]
      },
      "examples": [
        {
          "title": "Request-Example:",
          "content": "[{\n   \"training_category_id\"\t: \"13\" \n   \"page\"\t: \"1\" \n}]",
          "type": "array"
        }
      ]
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "HTTP/1.1 200 OK\n    {\n  \"data\": {\n  \"videos\": [\n  {\n  \"training_video_id\": \"38\",\n  \"title\": \"lorem Ispum 1 - 38\",\n  \"vimeo_id\": \"238573128\",\n  \"duration\": null,\n  \"date\": \"Nov 30, -0001\",\n  \"image\": \"http://mbk.lbatechnologies.com/image/catalog/videos/video-library-1.png\"\n  }\n\n  ],\n  \"categories\": [\n  {\n  \"training_category_id\": 0,\n  \"name\": \"All\"\n  }\n  ]\n  },\n  \"success\": true\n  }",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/training/videos.php",
    "groupTitle": "Training_Videos"
  },
  {
    "type": "post",
    "url": "/mapi/training/videos/weekly",
    "title": "Weekly Training Videos",
    "version": "0.1.0",
    "name": "Weekly_Videos",
    "group": "Training_Videos",
    "parameter": {
      "fields": {
        "Parameter": [
          {
            "group": "Parameter",
            "type": "Int",
            "optional": false,
            "field": "body.page",
            "description": "<p>Optional</p>"
          }
        ]
      },
      "examples": [
        {
          "title": "Request-Example:",
          "content": "[{\n  \n   \"page\"\t: \"1\" \n}]",
          "type": "array"
        }
      ]
    },
    "success": {
      "examples": [
        {
          "title": "Success-Response:",
          "content": "    HTTP/1.1 200 OK\n{\n      \"data\": {\n      \"videos\": [\n      {\n      \"training_video_id\": \"42\",\n      \"title\": \"Test Video Live Class Page\",\n      \"vimeo_id\": \"2057107\",\n      \"date\": \"Sep 09, 2020\",\n      \"image\": \"https://i.vimeocdn.com/video/86729167_295x166.jpg\",\n      \"duration\": \"6\"\n      }\n      ]\n      },\n      \"success\": true,\n      \"error\": null\n      }",
          "type": "json"
        }
      ],
      "fields": {
        "Success 200": [
          {
            "group": "Success 200",
            "type": "Object",
            "optional": false,
            "field": "data",
            "description": ""
          },
          {
            "group": "Success 200",
            "type": "Boolean",
            "optional": false,
            "field": "success",
            "description": ""
          }
        ]
      }
    },
    "filename": "./mapi/controller/training/videos.php",
    "groupTitle": "Training_Videos"
  }
] });
