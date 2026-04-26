<?php
class MealCategories
{
    use Model;

    protected $table = 'MealCategories';
    protected $primaryKey = 'MCategoryID';
    protected $allowedColumns = ['MCategoryID', 'MCategoryName'];

    public function findAll()
    {
        $query = "SELECT * FROM {$this->table}";
        return $this->query($query);
    }

    public function getCategoryNameById($categoryId)
    {
        $query = "SELECT MCategoryName FROM {$this->table} WHERE MCategoryID = :categoryId";
        $params = ['categoryId' => $categoryId];
        $result = $this->query($query, $params);

        // Return the category name if found, otherwise return null
        return $result[0]->MCategoryName ?? null;
    }

    public function getCategoryByName($name)
    {
        $query = "SELECT MCategoryID FROM {$this->table} WHERE MCategoryName = :name";
        $params = ['name' => $name];
        $result = $this->query($query, $params);
    }

    public function getAllCategories()
    {
        $query = "SELECT * FROM {$this->table}";
        return $this->query($query);
    }



}
?>