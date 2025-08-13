<?php

namespace App\Service;

use App\Entity\Orders;
use Symfony\Component\Routing\RouterInterface;

class CircularReferenceHandler
{
    private $router;

    public function __construct(RouterInterface $router)
    {
        $this->router = $router;
    }
    public function __invoke($object)
    {
        switch ($object) {
            case $object instanceof Orders;
                //return $this->router->generate('order_line_list', ['request' => $object->getName()]);
                //return $this->router->generate('order_line_list', ['request' => $object->getName()]);
                //return ('test');
        }
        return $object->getId();
    }
}
