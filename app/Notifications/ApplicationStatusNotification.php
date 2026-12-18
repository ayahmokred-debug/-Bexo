<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $status;
    protected $roleType;
    /**
     * Create a new notification instance.
     */
    public function __construct(string $status, string $roleType)
    {
        $this->status = $status;
        $this->roleType = $roleType;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->generateSubject();
        $message = $this->generateMessage();
        return (new MailMessage)
            ->subject($subject)
            ->greeting('مرحباً ' . $notifiable->first_name)
            ->line($message)
            ->action('عرض التفاصيل', url('/dashboard'))
            ->line('شكراً لاستخدامك منصتنا!');
    }
    private function generateSubject(): string
    {
        switch ($this->roleType) {
            case 'seller':
                return $this->status === 'approved'
                    ? 'تم قبول طلبك كتاجر '
                    : 'تم رفض طلبك كتاجر ';
            case 'delivery':
                return $this->status === 'approved'
                    ? 'تم قبول طلبك كموصل '
                    : 'تم رفض طلبك كموصل ';
            case 'company':
                return $this->status === 'approved'
                    ? 'تم قبول طلب شركتكم للشحن '
                    : 'تم رفض طلب شركتكم للشحن ';
            default:
                return 'تحديث حالة طلبك';
        }
    }

    private function generateMessage(): string
    {
        switch ($this->roleType) {
            case 'seller':
                return $this->status === 'approved'
                    ? ' تم قبول طلبك للانضمام كتاجر في المنصة، يمكنك الآن عرض منتجاتك.'
                    : 'نأسف، لم يتم قبول طلبك للانضمام كتاجر.';
            case 'delivery':
                return $this->status === 'approved'
                    ? 'تمت الموافقة على طلبك كموصل! يمكنك البدء في استقبال الطلبات.'
                    : 'نعتذر، تم رفض طلبك للانضمام كموصل.';
            case 'company':
                return $this->status === 'approved'
                    ? 'تم قبول شركتكم كشركة شحن معتمدة لدينا.'
                    : 'نعتذر، تم رفض طلب انضمام شركتكم للشحن.';
            default:
                return 'تم تحديث حالة طلبك.';
        }
    }
    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'status' => $this->status,
            'roleType' => $this->roleType,
            'subject' => $this->generateSubject(),
            'message' => $this->generateMessage(),
        ];
    }

    public function toDatabase($notifiable)
    {
        return [
            'status' => $this->status,
            'roleType' => $this->roleType,
            'subject' => $this->generateSubject(),
            'message' => $this->generateMessage(),
        ];
    }
}
