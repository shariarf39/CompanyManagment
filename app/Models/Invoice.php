<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Invoice extends Model {
    protected $fillable = ['company_name', 'customer_name', 'email', 'type', 'items', 'total_cost', 'invoice_number'];
}
