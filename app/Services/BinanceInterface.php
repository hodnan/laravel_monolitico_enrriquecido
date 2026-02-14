<?php

namespace App\Services;

interface BinanceInterface
{

    const PROD_URL = 'https://api.binance.com';
    const TEST_URL = 'https://testnet.binance.vision';
    const PROD_WSS = 'wss://stream.binance.com';
    const TEST_WSS = 'wss://stream.testnet.binance.vision';
}
