<?php
return [
    "menus" => [
        'dashboard' => "Dashboard",
        'client' => "Clients",
        'member' => "Members",
        'short_url' => "Short URLs",
        'logout' => "Logout",
    ],

    "global" =>[
        'invite' => "Invite",
        'cancel' => "Cancel",
        'save' => "Save",
        'generate_url' => "Generate URL",

        // messages
        'error_message'   => 'Something went wrong....please try again later!',
    ],

    "client" => [
        "title" => "Clients",
        "title_singular" => "Client",
        "fields" => [
            "name" => "Name",
            "email" => "Email",
            "users_count" => "Users",
            "total_urls" => "Total Generated URLs",
            "total_hits" => "Total URL Hits"
        ],
        'messages' => [
            'stored' => "Invite send successfull to client"
        ]
    ],

    "member" => [
        "title" => "Members",
        "title_singular" => "Member",
        "fields" => [
            "name" => "Name",
            "email" => "Email",
            "role" => "Role",
            "total_urls" => "Total Generated URLs",
            "total_hits" => "Total URL Hits"
        ],
        'messages' => [
            'stored' => "Invite send successfull to member"
        ]
    ],

    "short_url" => [
        "title" => "Short URLs",
        "title_singular" => "Short URL",
        "fields" => [
            "original_url" => "Original URL",
            "short_url" => "Short URL",
            "hits" => "Hits",
            "created_at" => "Created On",
            "client_name" => "Client Name",
            "user_name" => "User Name"
        ],
        'messages' => [
            'stored' => "Invite send successfull to member"
        ]
    ],
];
?>