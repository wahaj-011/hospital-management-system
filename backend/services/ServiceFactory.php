<?php
require_once __DIR__.'/AuthService.php';
require_once __DIR__.'/PatientService.php';
require_once __DIR__.'/DoctorService.php';
require_once __DIR__.'/AppointmentService.php';
class ServiceFactory{public static function create($serviceType){switch($serviceType){case'auth':return new AuthService();case'patients':return new PatientService();case'doctors':return new DoctorService();case'appointments':return new AppointmentService();default:throw new Exception("Invalid service type: ".$serviceType);}}}
