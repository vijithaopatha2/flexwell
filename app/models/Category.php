<?php

class Category
{
    use Model; 

    protected $table = 'Categories';
    protected $primaryKey = 'CategoryID';
    protected $allowedColumns = ['CategoryName','Description'];

    public function getCategoryNameById($categoryId)
    {
        $query = "SELECT CategoryName FROM {$this->table} WHERE CategoryID = :categoryId";
        $params = ['categoryId' => $categoryId];
        $result = $this->query($query, $params);

        // Return the category name if found, otherwise return null
        return $result[0]->CategoryName ?? null;
    }

    public function isCateogryExist($categoryName)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE CategoryName = :categoryName";
        $params = ['categoryName' => $categoryName];
        return $this->query($query, $params);
    }

    public function getCategoryById($categoryID)
    {
        $query = "SELECT * FROM {$this->table} WHERE CategoryID = :categoryID";
        $params = ['categoryID' => $categoryID];
        return $this->query($query, $params);
    }

    public function getAllCategories()
    {
        $query = "SELECT * FROM {$this->table}";
        return $this->query($query);
    }

    public function insertCategory($data)
    {
        $keys = array_keys($data);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $data);
    }

    public function updateCategory($categoryID, $data)
    {
        return $this->update($categoryID, $data, $this->primaryKey);
    }

    public function checkCategoriesInUse($id)
    {
        $query = "SELECT COUNT(*) as count FROM Exercises WHERE CategoryID = :id";
        $params = ['id' => $id];
        $result = $this->query($query, $params);
        return $result[0]->count > 0;
    }
}