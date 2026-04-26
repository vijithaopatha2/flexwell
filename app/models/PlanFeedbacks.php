<?php
 class PlanFeedbacks {
     use Model; // Assuming you're using a trait for model functionality// Model name
     protected $table = 'planfeedback'; // Specify the table name if different from the default
     protected $colums =['FeedbackID','PlanID','TrainerID','ClientID','FeedbackContent','FeedbackDate','Rating'];
     
     public function getAllFeedback(){
         $query = "SELECT f.*, c.FName As ClientName
               FROM {$this->table} AS f
               JOIN client AS c ON f.ClientID = c.ClientID
               ORDER BY f.FeedbackID DESC";
     return $this->query($query);
     }
     public function getFeedbackByID($feedbackID){
         $query = "SELECT * FROM {$this->table} WHERE FeedbackID = :feedbackID";
         $params = ['feedbackID' => $feedbackID];
         return $this->query($query, $params);
     }
     public function getFeedbackByPlanID($planID){
         $query = "SELECT * FROM {$this->table} WHERE PlanID = :planID";
         $params = ['planID' => $planID];
         return $this->query($query, $params);
     }
     public function getFeedbackByTrainerID($trainerID){
         $query = "SELECT * FROM {$this->table} WHERE TrainerID = :trainerID";
         $params = ['trainerID' => $trainerID];
         return $this->query($query, $params);
     }
     public function getFeedbackByClientID($clientID){
         $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID";
         $params = ['clientID' => $clientID];
         return $this->query($query, $params);
     }
     public function createFeedback($data){
         return $this->insert($data);
     }
 
     // Define any relationships or validation rules here if needed
 }