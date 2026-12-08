<?php

namespace CodebarAg\PostfinanceB2B\Client;

use Http\Client\Common\Plugin\HeaderDefaultsPlugin;
use Http\Client\Common\Plugin\LoggerPlugin;
use Http\Client\Common\PluginClient;
use Http\Discovery\Psr18ClientDiscovery;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Phpro\SoapClient\Caller\EngineCaller;
use Phpro\SoapClient\Caller\EventDispatchingCaller;
use Soap\Engine\LazyEngine;
use Soap\ExtSoapEngine\ExtSoapEngineFactory;
use Soap\ExtSoapEngine\ExtSoapOptions;
use Soap\Psr18Transport\Middleware\RemoveEmptyNodesMiddleware;
use Soap\Psr18Transport\Psr18Transport;
use Soap\Psr18WsseMiddleware\WsaMiddleware;
use Soap\Psr18WsseMiddleware\WSSecurity\Outbound;
use Soap\Psr18WsseMiddleware\WSSecurity\SecurityProfile;
use Soap\Psr18WsseMiddleware\WsseMiddleware;
use Symfony\Component\EventDispatcher\EventDispatcher;

use function Psl\invariant;

class PostfinanceClientFactory
{
    /**
     * @param  array{cache_wsdl: WSDL_CACHE_NONE|WSDL_CACHE_DISK|WSDL_CACHE_BOTH, wsdl: string, username: string, password: string, debug: bool}  $config
     */
    public static function factory(array $config): PostfinanceClient
    {
        invariant((bool) $config['wsdl'], 'No WSDL location available');
        invariant((bool) $config['username'], 'No username has been set. Please specify through .env POSTFINANCE_B2B_USERNAME');
        invariant((bool) $config['password'], 'No password has been set. Please specify through .env POSTFINANCE_B2B_PASSWORD');

        $options = ExtSoapOptions::defaults($config['wsdl'], [
            'soap_version' => SOAP_1_2,
            'cache_wsdl' => $config['cache_wsdl'],
        ])
            ->withClassMap(PostfinanceClassmap::getCollection());

        $transport = Psr18Transport::createForClient(
            new PluginClient(
                Psr18ClientDiscovery::find(),
                [
                    new HeaderDefaultsPlugin([
                        'User-Agent' => 'Laravel PostFinance B2B',
                    ]),
                    new RemoveEmptyNodesMiddleware,
                    new WsseMiddleware(
                        new SecurityProfile,
                        outbound: [
                            (new Outbound\Username($config['username']))
                                ->withPassword($config['password'])
                                ->withDigest(false)
                                // Keep the wire format of earlier releases: the UsernameToken always
                                // carried a Nonce and a Created timestamp.
                                ->withNonce(true)
                                ->withCreated(true),
                        ]
                    ),
                    // WS-Addressing 2005/08 (the default of the unified middleware).
                    new WsaMiddleware,
                    ...($config['debug'] ? [
                        new LoggerPlugin(
                            (new Logger('http'))->pushHandler(
                                new StreamHandler(STDOUT)
                            ),
                            new RedactingHttpMessageFormatter(maxBodyLength: 99999)
                        ),
                    ] : []),
                ]
            )
        );

        // ext-soap encodes and decodes the messages into the classmapped types, as before; the engine
        // is lazy so the WSDL is only loaded on the first call.
        $engine = new LazyEngine(
            static fn () => ExtSoapEngineFactory::fromOptionsWithTransport($options, $transport)
        );

        $eventDispatcher = new EventDispatcher;
        $caller = new EventDispatchingCaller(new EngineCaller($engine), $eventDispatcher);

        return new PostfinanceClient($caller);
    }
}
