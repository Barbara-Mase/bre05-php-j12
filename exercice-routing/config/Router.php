<?php 

class Router {
    
    public function __construct() {
        
    }
    
    public function handleRequest(array $get) : void {
        
        //Si $_GET["route"] existe
        if (isset($_GET["route"])) {
            
            if($_GET["route"] === "a-propos") {
             //si $_GET["route"] vaut "a-propos"
                 $ctrl = new PageController();
                 $ctrl -> about();
                //var_dump($ctrl);
            } else if($_GET["route"] === "contact") {
                $ctrl = new PageController();
                $ctrl -> contact;
                
            } else {
            //Dans tous les autres cas
                $ctrl = new PageController();
                $ctrl -> notFound();
                //var_dump($ctrl);
            }
        } else {
        //Si $_GET["route"] n'existe pas
            $ctrl = new PageController;
            $ctrl -> home();
        //var_dump($ctrl);
        }
    }
}