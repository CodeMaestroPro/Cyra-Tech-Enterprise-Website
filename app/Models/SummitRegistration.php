<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SummitRegistration extends Model
{
    public const CATEGORIES = [
        'Developer / Tech Professional', 'Inventor / Innovator', 'Researcher / Academic',
        'Entrepreneur / Startup Founder', 'Engineer / Technologist', 'Investor / Business Owner',
        'Student / Young Talent', 'Government / Institution', 'Other',
    ];

    public const INTERESTS = [
        'Agriculture & Food Security', 'Energy & Renewable Technology',
        'Education & EdTech', 'Healthcare & Medical Technology',
        'ICT, AI & Digital Transformation', 'Environment & Climate Action',
        'Engineering & Manufacturing', 'Transportation & Infrastructure',
        'Finance & Business', 'Governance & Public Services',
        'Research & Development', 'Other',
    ];

    protected $fillable = [
        'reference', 'full_name', 'organisation', 'designation', 'phone', 'email',
        'location', 'category', 'category_other', 'interests', 'interest_other',
        'has_showcase', 'showcase_description', 'declaration',
    ];

    protected function casts(): array
    {
        return ['interests' => 'array', 'has_showcase' => 'boolean', 'declaration' => 'boolean'];
    }
}
