<?php

require "./bibliotecas/PHPMailer/Exception.php";
require "./bibliotecas/PHPMailer/OAuthTokenProvider.php";
require "./bibliotecas/PHPMailer/OAuth.php";               
require "./bibliotecas/PHPMailer/PHPMailer.php";
require "./bibliotecas/PHPMailer/POP3.php";
require "./bibliotecas/PHPMailer/SMTP.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;     

class Mensagem {
    private $para = null;
    private $assunto = null; 
    private $mensagem = null;
    public $status = array('codigo_status' => null, 'descricao_status' => '');


    public function __get($atributo) {
        return $this->$atributo;
    }
    
    public function __set($atributo, $valor) {
        $this->$atributo = $valor;
    }

    public function mensagemValida() {
        if(empty($this->para) || empty($this->assunto) || empty($this->mensagem)) {
            return false;
        }

        return true;
    }
}

$mensagem = new Mensagem();
$mensagem->__set('para', $_POST['para']);
$mensagem->__set('assunto', $_POST['assunto']);
$mensagem->__set('mensagem', $_POST['mensagem']);


if(!$mensagem->mensagemValida()) {
    echo 'Mensagem não é válida';
    header('Location: index.php');
    header('Location: index.php');
} 

$mail = new  PHPMailer ( true );

try {
     // Configurações do servidor 
    $mail-> SMTPDebug =  false ;              //SMTP :: DEBUG_SERVER ;  // Habilitar saída de depuração detalhada 
    $mail-> isSMTP ();                                             // Enviar usando SMTP 
    $mail-> Host        = ' smtp.gmail.com ' ;                      // Definir o servidor SMTP para envio 
    $mail-> SMTPAuth    = true ;                                    // Habilitar autenticação SMTP 
    $mail-> Username    = ' email@email.com ' ;                      // Nome de usuário SMTP 
    $mail-> Password    = '12345' ;                                // Senha SMTP 
    $mail-> SMTPSecure = PHPMailer:: ENCRYPTION_SMTPS ;             // Habilitar criptografia TLS implícita 
    $mail-> Port        = 465 ;                                     // Porta TCP para conexão; use 587 se você tiver definido `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    
    // Destinatários $ mail- > setFrom ( 'from@example.com ' , ' Mailer ' ) ;
    $mail-> addAddress ( $mensagem->__get('para') );      //Adicionar um destinatário 
    $mail-> addAddress ( 'ellen@example.com ' ) ;         // O nome é opcional 
    // $mail-> addReplyTo ( 'info@example.com ' , ' Information ' );
    //$mail-> addCC ( 'cc@example.com ' ) ;
    ///$mail-> addBCC ( 'bcc@example.com ' ) ;

    //Anexos 
    //$mail-> addAttachment ( ' /var/tmp/file.tar.gz ' );          //Adicionar anexos 
    //$mail-> addAttachment ( ' /tmp/image.jpg ' , ' new.jpg ' );     //Nome opcional

    //Conteúdo 
    $mail-> isHTML ( true );                                   //Define o formato do e-mail para HTML 
    $mail-> Subject = $mensagem->__get('assunto') ;
    $mail-> Body     = $mensagem->__get('mensagem') ;
    $mail-> AltBody = ' Este é o corpo em texto simples para clientes de e-mail que não suportam HTML ' ;

    $mail-> send ();
    $mensagem->status['codigo_status'] = 1;
    $mensagem->status['descricao_status'] = ' E-mail enviado com sucesso ';
} catch ( Exception $e ) {
    $mensagem->status['codigo_status'] = 2;
    $mensagem->status['descricao_status'] = " E-mail não pôde ser enviado ". $mail-> ErrorInfo ;
     
}

?> 

<html
    header>
        <meta charset="utf-8" />
        <title>App Mail Send</title>

        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    </header>
    <body>

        <div class="container">
            <div class="py-3 text-center">
                <img class="d-block mx-auto mb-2" src="logo.png" alt="" width="72" height="72">
                <h2>Send Mail</h2>
                <p class="lead">Seu app de envio de e-mails particular!</p>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <?php if($mensagem->status['codigo_status'] == 1) { ?>

                        <div class="container">
                            <h1 class="display-4 text-success">Sucesso</h1>
                            <p><?= $mensagem->status['descricao_status'] ?></p>
                            <a href="index.php" class="btn btn-success btn-lg mt-5">Voltar</a>
                        </div>

                    <?php } ?>

                    <?php if($mensagem->status['codigo_status'] == 2) { ?>

                        <div class="container">
                            <h1 class="display-4 text-danger">Ops!</h1>
                            <p><?= $mensagem->status['descricao_status'] ?></p>
                            <a href="index.php" class="btn btn-danger btn-lg mt-5">Voltar</a>
                        </div>

                    <?php } ?>
                </div>
            </div>
        </div>
    </body>
</html>