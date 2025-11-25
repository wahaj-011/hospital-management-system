<?php
class Response{public static function json($status,$message,$data=null){header('Content-Type: application/json');http_response_code($status);echo json_encode(['status'=>$status,'message'=>$message,'data'=>$data]);exit;}public static function success($message,$data=null){self::json(200,$message,$data);}public static function error($message,$status=400){self::json($status,$message);}}
