<?php

require __DIR__ . '/vendor/autoload.php';

use App\Kernel;
use Order\OrderInterface;
use Spiral\RoadRunner\Worker;
use Promocode\PromocodInterface;
use Orderline\OrderlineInterface;
use Spiral\RoadRunner\GRPC\Server;
use Spiral\RoadRunner\GRPC\Invoker;
use Symfony\Component\Dotenv\Dotenv;
use Promocodeline\PromocodelineInterface;
use Symfony\Component\DependencyInjection\Loader\Configurator\ServiceConfigurator;


$dotenv = new Dotenv();
$dotenv->load(__DIR__ . '/.env');

$kernel = new Kernel('prod', true);
$kernel->boot();
$container = $kernel->getContainer();
$promocodelineService = $container->get('grpc.service.promocodeline_service');
$orderService = $container->get('grpc.service.order_service');
$promocodeService = $container->get('grpc.service.promocode_service');
$orderlineService = $container->get('grpc.service.orderline_service');
$server = new Server(new Invoker(), [
    'debug' => true,
]);
$server->registerService(PromocodelineInterface::class, $promocodelineService);
$server->registerService(OrderInterface::class, $orderService);
$server->registerService(PromocodInterface::class, $promocodeService);
$server->registerService(OrderlineInterface::class, $orderlineService);
$server->serve(Worker::create());
