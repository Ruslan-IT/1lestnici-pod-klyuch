<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class EmailForQueuing extends Mailable
{
    use Queueable, SerializesModels;
    protected $data;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        //Log::debug(print_r($this->data, true));

        $this->from(env('MAIL_FROM_ADDRESS'), $this->data['mail_from_name'] ?? env('MAIL_FROM_NAME'))
            ->subject($this->data['topic'])
            ->view('emails.'.$this->data['template'],["data"=>$this->data]);
        foreach ($this->data['files'] ?? [] as $file){
            $this->attach($file);
        }
        return $this;
    }
}
