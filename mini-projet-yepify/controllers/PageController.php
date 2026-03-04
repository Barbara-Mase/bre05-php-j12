<?php 

class PageController {
    
    public function __construct() {
        
    }
    
    public function home() : void {
        $route = "home";
        require "./templates/layout.phtml";

    }
    
    public function tarifs() : void {
        $route = "tarifs";
        require "./templates/layout.phtml";

    }
    
    public function notFound() : void {
        $route = "notFound";
        require "./templates/layout.phtml";

        
    }
}