<?php declare (strict_types=1); 
class Router
{ 
    private array $routes = []; public function add(string $path, Closure $handler)
    {
     $this->routes[$path]=$handler; 
    } 
    public function dispatch(string $path){ 

        /* if(array_key_exists($path, $this->routes)){ 
        $handler=$this->routes[$path]; call_user_func($handler);
        } 
        else
        {
        echo "Page not Found";
        } */

        /*
        array_key_exists($path, $this->routes) → Kullanıcının istediği $path (ör. /about) dizide var mı diye kontrol ediyor.
        $handler = $this->routes[$path]; → Eğer varsa, o path’e ait callback fonksiyonu $handler değişkenine atıyor.
        call_user_func($handler); → $handler bir fonksiyon olduğu için bunu çalıştırıyor. Yani kullanıcı /about yazdıysa, function() { echo "About Page"; } çalışıyor ve ekrana "About Page" yazıyor.
        else { echo "Page not Found"; } → Eğer $path dizide yoksa, kullanıcı yanlış bir URL’ye gitmiş demektir. O zaman "Page not Found" yazıyor.
        */

        foreach ($this->routes as $route => $handler){ 
        $pattern = preg_replace("#\{\w+\}#","([^\/]+)",$route); if(preg_match("#^$pattern$#",$path,$matches)) {
        array_shift($matches); call_user_func_array($handler,$matches);
     return; 
     /*
     foreach ($this->routes as $route => $handler) → Tüm route’ları tek tek kontrol ediyor. $route path (örn: /user/{id}), $handler callback fonksiyon.
     preg_replace("#\{\w+\}#", "([^\/]+)", $route) → Route içindeki {param} gibi değişkenleri regex pattern’e çeviriyor.
     Örnek: /user/{id} → /user/([^\/]+)
([^\/]+) → / karakteri hariç bir veya daha fazla karakter demek.
preg_match("#^$pattern$#", $path, $matches) → Kullanıcının girdiği $path regex ile route pattern’ine uyuyor mu diye kontrol ediyor.
$matches → regex ile eşleşen değerleri içeren dizi.
Örnek: $path = "/user/42" ve $route = "/user/{id}" ise $matches = ["user/42", "42"].

array_shift($matches); → İlk eleman genellikle tüm eşleşme (user/42) olduğu için onu kaldırıyor. Artık $matches sadece parametreleri içeriyor (["42"]).
call_user_func_array($handler, $matches); → Callback fonksiyonunu çalıştırıyor ve $matches’i parametre olarak gönderiyor.

Örnek: function($id) { echo $id; } → $id = 42 olarak çalışır.
return; → Route bulundu ve çalıştırıldı, döngüden çıkıyor.
     
     */
}
 } 
 echo "Page not found"; }
  }
   ?>