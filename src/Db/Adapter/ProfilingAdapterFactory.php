<?php
/**
 * Created by Inditel Meedia OÜ
 * User: Oliver Leisalu
 */

namespace BjyProfiler\Db\Adapter;

use BjyProfiler\Db\Profiler;
use Interop\Container\ContainerInterface;
use Psr\Log\LoggerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

class ProfilingAdapterFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, array $options = null)
    {
        $config = $container->get('Configuration');
        $adapter = new ProfilingAdapter($config['db']);

        if ('cli' === php_sapi_name()) {
            if($container->has(LoggerInterface::class)){
                $logger = $container->get(LoggerInterface::class);
            } else {
                $logger = new Logger('app');
            }
            // write queries profiling info to stdout in CLI mode
            $logger->pushHandler(new StreamHandler('php://stdout', Logger::DEBUG));
            $adapter->setProfiler(new Profiler\LoggingProfiler($logger));
        } else {
            $adapter->setProfiler(new Profiler\Profiler());
        }
        return $adapter;
    }
}
