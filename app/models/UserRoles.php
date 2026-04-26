<?php

class UserRoles{
    use Model;

    protected $table = 'userroles';

    protected $allowedColumns = [
        'RoleID',
        'Role',
        'Description'
    ];

    public function validate($data)
    {
        $this->errors = [];

        if(empty($data['RoleName']))
        {
            $this->errors['RoleName'] = "Role Name is required";
        }

        if(empty($this->errors))
        {
            return true;
        }

        return false;
    }

    public function getRoleByID($roleID)
    {
        $query = "SELECT * FROM $this->table WHERE RoleID = :roleID";
        $params = [
            'roleID' => $roleID
        ];
        return $this->query($query, $params);
    }
}