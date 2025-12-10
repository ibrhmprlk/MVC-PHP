<?php

declare(strict_types=1);
//declare =>PHP’de bir dil bildirimi. Yani PHP’ye “bu dosyada bazı şeyler şöyle çalışsın” diye emir veriyorsun.

//strict_types => declare(strict_type=s1); //Bu dosyanın içinde tip hatalarına göz yumma, biri yanlış tip gönderirse direkt hata fırlat demek.

//ticks => declare(ticks=1); // Her bir “tick”te callback çalıştırılmasını sağlar ama zaten modern projelerde pek kullanılmıyor.

//declare, dosya seviyesinde PHP’nin çalışma şeklini ayarlamak için kullanılır.

use Phroute\Phroute\RouteCollector;
use Phroute\Phroute\Dispatcher;
$path =  parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
//parse_url => URL’i tek bir string olarak görmek yerine, içindeki her kısmı çekip sana dizi olarak verir.

require "vendor/autoload.php";
$router =new RouteCollector;
$router->any('/', function () {
    return "This is the homepage";
});
/*
$router->any(...) → Bu, HTTP metodunun GET, POST, PUT, DELETE vs. fark etmeksizin her tür isteği yakalayacak bir route tanımlar. Yani kullanıcı siteye GET ile mi gelirse, POST ile mi gönderirse, fark etmez; bu route çalışır.

'/' → Bu, route’un URL yolunu belirtir. Burada '/' site ana sayfasını ifade ediyor. Yani http://localhost/ veya sitenin ana URL’si.

function () { return "This is the homepage"; } → Bu route çalıştığında yapılacak işlemi belirler. Burada basitçe "This is the homepage" stringini döndürüyor.
*/
$router->get("/products/{id:\d+}",function($id){
return "This is the page for product $id";
});

$dispatcher = new Dispatcher($router->getData());

$response = $dispatcher->dispatch($_SERVER['REQUEST_METHOD'], $path);
/*
$dispatcher → Bu, daha önce $router ile tanımladığın route’ları çalıştıran/teslim eden nesne. Yani hangi URL’ye hangi fonksiyonun çalışacağını buluyor.
dispatch() → Dispatcher, route’ları “uygulayan” metot. Yani gelen isteği alır ve hangi route’a denk geldiğini kontrol eder, sonra o route’un callback fonksiyonunu çalıştırır.
$_SERVER['REQUEST_METHOD'] → Bu PHP’nin global değişkeni. Kullanıcının isteğinin HTTP metodunu verir. Örnek: "GET", "POST", "PUT" vs. Yani kullanıcı GET ile gelmişse "GET" değerini alır.
$path → Bu, kullanıcının isteği yaptığı URL yolunu içerir. Örnek: /about veya /contact. Genellikle şöyle hesaplanır:
*/ 

echo $response;
/*
require "Router.php";
$router = new Router;
$router->add("/",function(){
echo "This is the homepage";
});

$router->add("/products/{id}",function($id){
    echo "This is the page for product $id";
});
$router->add("/products/{id}/orders/{order_id}",function($id,$order_id){
    echo" This is the page for product $id, and order $order_id";
});
$router->dispatch($path);


/*
switch($path){
    case "/":
        echo "This is the homepage";
        break;
    case "/about":
        echo "This is the about page";
        break;
    case "/contact":
        echo"This is the contact page";
        break;
    default:
    echo"Page not found";

}
*/


?>