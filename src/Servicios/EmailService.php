<?php
class EmailService {
    public function sendTicket($toEmail, $userName, $pdfContent, $fileName) {
        // 1. Log de simulación (Para ver que "funciona" en XAMPP sin configurar SMTP)
        $logFile = __DIR__ . '/../../email_log.txt';
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] Enviando correo a: $toEmail. Asunto: Tus Boletos AeroFic. Adjunto: $fileName\n";
        
        file_put_contents($logFile, $logEntry, FILE_APPEND);

        // Aquí iría la lógica real con PHPMailer... Si funcionara el maldito gmail
        /*
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $env['SMTP_HOST'];
        $mail->addAddress($toEmail);
        $mail->addStringAttachment($pdfContent, $fileName);
        $mail->send();
        */

        return true;
    }
}
?>