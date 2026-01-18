<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $table = 'leads';
    protected $primaryKey = 'id';

    protected $fillable = [
        'leadnumber',
        'firstname',
        'lastname',
        'email',
        'age',
        'gender_id',
        'country_id',
        'region_id',
        'city_id',
        'user_id',
        'converted',
        'student_id'
    ];

    public function gender(){
        return $this->belongsTo(Gender::class);
    }

    public function country(){
        return $this->belongsTo(Country::class);
    }

    public function region(){
        return $this->belongsTo(Region::class);
    }

    public function city(){
        return $this->belongsTo(City::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function($lead){
            $lead->leadnumber = self::generateleadnumber();
        });
    }

    protected static function generateleadnumber(){
        $latestlead = Lead::latest()->first();
        $latestid = $latestlead ? $latestlead->id : 0;

        $newleadid = "LD".str_pad($latestid+1,8,'0',STR_PAD_LEFT);

        while(Lead::where('leadnumber',$newleadid)->exists()){
            $latestid++;

            $newleadid = "LD".str_pad($latestid,8,'0',STR_PAD_LEFT);
        }

        return $newleadid;
    }

    public function converted(){
        return $this->converted === 1;
    }

    public function convertToStudent(){

        $this->update([
            'converted'=>true
        ]);

        return true;
    }

}
