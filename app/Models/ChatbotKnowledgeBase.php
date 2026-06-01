<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChatbotKnowledgeBase extends Model
{
    use HasFactory;
    
    protected $table = 'chatbot_knowledge_base';
    
    protected $fillable = [
        'question_pattern',
        'answer_text', 
        'category',
        'step_identifier',
        'options',
        'is_active',
        'display_order',
        'metadata'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'options' => 'array',
        'metadata' => 'array',
        'display_order' => 'integer'
    ];
    
    // Scopes para consultas comuns
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeByStep($query, $step)
    {
        return $query->where('step_identifier', $step);
    }
    
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
    
    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order')->orderBy('created_at');
    }
    
    // Métodos úteis
    public function getNextStep()
    {
        return $this->metadata['next_step'] ?? null;
    }
    
    public function getInputType()
    {
        return $this->metadata['input_type'] ?? 'multiple_choice';
    }
    
    public function hasValidation()
    {
        return isset($this->metadata['validation']);
    }
    
    public function getValidationRules()
    {
        return $this->metadata['validation'] ?? [];
    }
}
