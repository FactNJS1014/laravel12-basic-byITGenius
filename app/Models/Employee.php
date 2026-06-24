<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory; //ห ใช้ HasFactory trait
    protected $table = 'employees'; // ชื่อตาราง
    protected $primaryKey = 'id'; // คีย์หลัก
    public $timestamps = false; // ใช้ timestamps  
    
    protected $fillable = ['fullname','gender', 'email', 'age', 'tel', 'address', 'avatar']; // กำหนดให้สามารถเพิ่มข้อมูลในฟิลด์ดังกล่าวได้

}
