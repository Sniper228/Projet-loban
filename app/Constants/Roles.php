<?php

namespace App\Constants;

class Roles
{
    public const SUPER_ADMIN = 'super admin';
    public const ADMIN = 'admin';

    public const PORTER = 'porter';

    public const USER = 'user';

    public const ALL_ROLES = [
        self::SUPER_ADMIN,
        self::ADMIN,
        self::PORTER,
        self::USER,
    ];

    public const ROLE_PERMISSIONS = [
        self::SUPER_ADMIN => [

        ],

        self::ADMIN => [
            Permissions::VIEW_ANY_VEHICLE,
            Permissions::VIEW_VEHICLE,
            Permissions::CREATE_VEHICLE,
            Permissions::UPDATE_VEHICLE,
            Permissions::DELETE_ANY_VEHICLE,

            Permissions::VIEW_ANY_PILOTE,
            Permissions::VIEW_PILOTE,
            Permissions::CREATE_PILOTE,

            Permissions::VIEW_ANY_AGENCY_PRICING_RULE,
            Permissions::VIEW_AGENCY_PRICING_RULE,
            Permissions::CREATE_AGENCY_PRICING_RULE,
            Permissions::UPDATE_AGENCY_PRICING_RULE,
            Permissions::DELETE_AGENCY_PRICING_RULE,
            Permissions::DELETE_ANY_AGENCY_PRICING_RULE,


            Permissions::VIEW_ANY_AGENCY_VEHICLE_SETTING,
            Permissions::VIEW_AGENCY_VEHICLE_SETTING,
            Permissions::CREATE_AGENCY_VEHICLE_SETTING,
            Permissions::UPDATE_AGENCY_VEHICLE_SETTING,
            Permissions::DELETE_AGENCY_VEHICLE_SETTING,


            Permissions::VIEW_ANY_TRANSPORT,
            Permissions::VIEW_TRANSPORT,

            Permissions::VIEW_ANY_PERMISSION,
            Permissions::VIEW_PERMISSION,

            Permissions::VIEW_ANY_ROLE,
            Permissions::VIEW_ROLE,
            Permissions::CREATE_ROLE,
            Permissions::UPDATE_ROLE,
            Permissions::DELETE_ROLE,

            Permissions::VIEW_ANY_PILOTE_INVITATION,
            Permissions::VIEW_PILOTE_INVITATION,
            Permissions::CREATE_PILOTE_INVITATION,

            Permissions::VIEW_ANY_VEHICLE_ASSIGNMENT,
            Permissions::VIEW_VEHICLE_ASSIGNMENT,
            Permissions::CREATE_VEHICLE_ASSIGNMENT,
            Permissions::UPDATE_VEHICLE_ASSIGNMENT,

            Permissions::VIEW_ANY_DRIVER_CONTRACT,
            Permissions::VIEW_DRIVER_CONTRACT,
            Permissions::VIEW_DRIVER_CONTRACT,


            Permissions::VIEW_ANY_TRUCK_TRIP,
            Permissions::VIEW_TRUCK_TRIP,
            Permissions::CREATE_TRUCK_TRIP,
            Permissions::UPDATE_TRUCK_TRIP,

            Permissions::VIEW_ANY_TARIFF_RULE,
            Permissions::VIEW_TARIFF_RULE,
            Permissions::CREATE_TARIFF_RULE,
            Permissions::UPDATE_TARIFF_RULE,
         
   
        ],
        self::PORTER => [
            Permissions::VIEW_ANY_VEHICLE,
            Permissions::VIEW_ANY_VEHICLE_TYPE,
            Permissions::VIEW_TRANSPORT,
            Permissions::VIEW_ANY_TRANSPORT,
            Permissions::UPDATE_TRANSPORT,
        ],
        self::USER => [
            Permissions::VIEW_VEHICLE,
            Permissions::VIEW_ANY_VEHICLE,

            Permissions::VIEW_ANY_VEHICLE_TYPE,
            Permissions::VIEW_VEHICLE_TYPE,

            Permissions::VIEW_ANY_COMPANY,
            Permissions::VIEW_COMPANY,

            Permissions::VIEW_TRANSPORT,
            Permissions::VIEW_ANY_TRANSPORT,
            Permissions::CREATE_TRANSPORT,
            Permissions::UPDATE_TRANSPORT,

            Permissions::VIEW_AGENCY_PRICING_RULE,
            Permissions::VIEW_ANY_AGENCY_PRICING_RULE,
        ],
    ];
}
