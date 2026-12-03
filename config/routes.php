<?php

declare(strict_types=1);

use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

return static function (RoutingConfigurator $routingConfigurator): void {
    $routingConfigurator->import('routing.controllers');

    // Since Symfony 8.2, a route can render a template directly, without a controller.
    // https://symfony.com/doc/current/templates.html#rendering-a-template-directly-from-a-route
    $routingConfigurator->add('App\Controller\StimulusAction', '/stimulus')
        ->template('App/Controller/StimulusAction.html.twig');
};
