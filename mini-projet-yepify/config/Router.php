<?php


class Router {

     public function __construct() {
         
     }
     
     public function handleRequest(array $get) : void {
         
         if(isset($_GET["route"])) {
             if($_GET["route"] === "tarifs") {
                 $ctrl = new PageController();
                 $ctrl  -> tarifs();
             } else {
                 $ctrl = new PageController();
                 $ctrl -> notFound();
             }
         } else {
          $ctrl = new PageController();
          $ctrl -> home();
         }
     }
     
}