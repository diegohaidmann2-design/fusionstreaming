<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'city',
        'name',
        'whatsapp',
        'had_sky',
        'contact_reason',
        'completed',
        'conversation_log',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'had_sky' => 'boolean',
        'completed' => 'boolean',
        'conversation_log' => 'array',
    ];

    public function addToConversationLog($step, $question, $answer)
    {
        $log = $this->conversation_log ?? [];
        $log[] = [
            'step' => $step,
            'question' => $question,
            'answer' => $answer,
            'timestamp' => now()->toISOString(),
        ];
        $this->update(['conversation_log' => $log]);
    }

    public function createLead()
    {
        if ($this->completed && $this->name && $this->whatsapp) {
            Lead::create([
                'name' => $this->name,
                'phone' => $this->whatsapp,
                'email' => null,
                'city' => $this->city,
                'interest' => $this->contact_reason ?: 'Chat Quiz',
                'message' => $this->generateLeadNotes(),
                'ip_address' => $this->ip_address,
                'device_type' => $this->detectDeviceType(),
                'state' => 'ES',
            ]);
        }
    }

    private function generateLeadNotes()
    {
        $notes = "Lead gerado via Chat Quiz:\n";
        $notes .= "Cidade: " . $this->city . "\n";
        $notes .= "Já teve Sky: " . ($this->had_sky ? 'Sim' : 'Não') . "\n";
        $notes .= "Motivo do contato: " . $this->contact_reason . "\n";
        
        if ($this->conversation_log) {
            $notes .= "\nHistórico da conversa:\n";
            foreach ($this->conversation_log as $entry) {
                $notes .= "- {$entry['question']}: {$entry['answer']}\n";
            }
        }

        return $notes;
    }

    private function detectDeviceType()
    {
        if (empty($this->user_agent)) return 'unknown';
        
        $userAgent = strtolower($this->user_agent);
        
        if (strpos($userAgent, 'mobile') !== false || strpos($userAgent, 'android') !== false || strpos($userAgent, 'iphone') !== false) {
            return 'mobile';
        } elseif (strpos($userAgent, 'tablet') !== false || strpos($userAgent, 'ipad') !== false) {
            return 'tablet';
        } else {
            return 'desktop';
        }
    }
}