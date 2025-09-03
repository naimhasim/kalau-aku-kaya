<?php

namespace App\Enums;

enum AssetType: string
{
    case CASH = 'CASH';
    case STOCKS = 'STOCKS';
    case BONDS = 'BONDS';
    case REAL_ESTATE = 'REAL_ESTATE';
    case COMMODITIES = 'COMMODITIES';
    case MUTUAL_FUNDS = 'MUTUAL_FUNDS';
    case FIXED_ETF = 'FIXED_ETF';
    case VARIABLE_ETF = 'VARIABLE_ETF';
    case CRYPTOCURRENCY = 'CRYPTOCURRENCY';
}
