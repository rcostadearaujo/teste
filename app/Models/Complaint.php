<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Complaint extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'protocol',
        'name',
        'email',
        'phone',
        'cpf',
        'type',
        'subject',
        'description',
        'status',
        'response',
        'responded_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'responded_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($complaint) {
            if (empty($complaint->protocol)) {
                $complaint->protocol = self::generateProtocol();
            }
        });
    }

    /**
     * Generate a unique protocol number.
     *
     * @return string
     */
    public static function generateProtocol(): string
    {
        do {
            $protocol = date('Ymd') . '-' . strtoupper(Str::random(8));
        } while (self::where('protocol', $protocol)->exists());

        return $protocol;
    }

    /**
     * Get the complaint type in a readable format.
     *
     * @return string
     */
    public function getTypeLabel(): string
    {
        $types = [
            'reclamacao' => 'Reclamação',
            'sugestao' => 'Sugestão',
            'elogio' => 'Elogio',
            'denuncia' => 'Denúncia',
        ];

        return $types[$this->type] ?? $this->type;
    }

    /**
     * Get the complaint status in a readable format.
     *
     * @return string
     */
    public function getStatusLabel(): string
    {
        $statuses = [
            'pendente' => 'Pendente',
            'em_analise' => 'Em Análise',
            'respondida' => 'Respondida',
            'arquivada' => 'Arquivada',
        ];

        return $statuses[$this->status] ?? $this->status;
    }
}
