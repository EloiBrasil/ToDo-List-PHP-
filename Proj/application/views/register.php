<?php
defined('BASEPATH') OR exit('No direct script access allowed');

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - StudyTodo</title>

  <style>
    *{
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", sans-serif;
    }

    body{
      height: 100vh;
      background: #ffffff;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
      position: relative;
    }

    /* detalhes decorativos */
    .bg-shape{
      position: absolute;
      border-radius: 50%;
      filter: blur(40px);
      opacity: 0.18;
      z-index: 0;
    }

    .shape1{
      width: 300px;
      height: 300px;
      background: #7b2cbf;
      top: -100px;
      left: -100px;
    }

    .shape2{
      width: 250px;
      height: 250px;
      background: #9d4edd;
      bottom: -100px;
      right: -80px;
    }

    .login-container{
      width: 950px;
      max-width: 95%;
      height: 600px;
      background: #fff;
      border-radius: 28px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      overflow: hidden;
      box-shadow: 0 20px 40px rgba(123, 44, 191, 0.15);
      position: relative;
      z-index: 1;
    }

    /* lado esquerdo */
    .left-side{
      background: linear-gradient(135deg, #7b2cbf, #5a189a);
      color: white;
      padding: 60px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
    }

    .left-side h1{
      font-size: 3rem;
      margin-bottom: 20px;
      line-height: 1.1;
    }

    .left-side p{
      font-size: 1rem;
      line-height: 1.7;
      opacity: 0.9;
      max-width: 400px;
    }

    .badge{
      width: fit-content;
      padding: 10px 18px;
      border-radius: 999px;
      background: rgba(255,255,255,0.15);
      margin-bottom: 25px;
      font-size: 0.9rem;
      backdrop-filter: blur(10px);
    }

    /* lado direito */
    .right-side{
      padding: 70px 60px;
      display: flex;
      justify-content: center;
      flex-direction: column;
    }

    .right-side h2{
      color: #5a189a;
      font-size: 2rem;
      margin-bottom: 10px;
    }

    .subtitle{
      color: #777;
      margin-bottom: 35px;
    }

    .input-group{
      margin-bottom: 20px;
    }

    .input-group label{
      display: block;
      margin-bottom: 8px;
      color: #5a189a;
      font-weight: 600;
    }

    .input-group input{
      width: 100%;
      padding: 15px;
      border-radius: 14px;
      border: 2px solid #ece1f8;
      background: #faf7ff;
      outline: none;
      transition: 0.3s;
      font-size: 1rem;
    }

    .input-group input:focus{
      border-color: #7b2cbf;
      background: #fff;
      box-shadow: 0 0 0 4px rgba(123, 44, 191, 0.1);
    }

    .login-btn{
      width: 100%;
      padding: 15px;
      border: none;
      border-radius: 14px;
      background: linear-gradient(135deg, #7b2cbf, #9d4edd);
      color: white;
      font-size: 1rem;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
      margin-top: 10px;
    }

    .login-btn:hover{
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(123, 44, 191, 0.25);
    }

    .extra-links{
      margin-top: 25px;
      text-align: center;
      color: #666;
      font-size: 0.95rem;
    }

    .extra-links a{
      color: #7b2cbf;
      text-decoration: none;
      font-weight: 600;
    }

    .extra-links a:hover{
      text-decoration: underline;
    }

    @media(max-width: 850px){

      .login-container{
        grid-template-columns: 1fr;
        height: auto;
      }

      .left-side{
        padding: 40px;
      }

      .left-side h1{
        font-size: 2.2rem;
      }

      .right-side{
        padding: 40px;
      }
    }
  </style>
</head>
<body>

  <div class="bg-shape shape1"></div>
  <div class="bg-shape shape2"></div>

  <div class="login-container">

    <div class="left-side">
      <div class="badge">📚 Study Focus</div>

      <h1>Organize seus estudos de forma inteligente</h1>

      <p>
        Gerencie tarefas, acompanhe sua produtividade semanal
        e entre no modo foco com Pomodoro para manter a concentração.
      </p>
    </div>

    <div class="right-side">
      <h2>Bem-vindo 👋</h2>
      <p class="subtitle">
        Crie sua conta para acessar seu painel de produtividade.
      </p>


      <?php 
        echo form_open();
        echo "<div class='input-group'>";
        echo form_label('Usuario', 'user');
        echo form_input('user', '', ['type' => 'text', 'placeholder' => 'Digite seu usuario'], set_value('user'));
        echo "</div>";
        echo "<div class='input-group'>";
        echo form_label('Senha', 'password');
        echo form_password('password', '', ['type' => 'password', 'placeholder' => 'Digite sua senha'], set_value('password'));
        echo form_label('Confirmar Senha', 'confirm_password');
        echo form_password('confirm_password', '', ['type' => 'password', 'placeholder' => 'Confirme sua senha'], set_value('confirm_password'));
        echo "</div>";
        echo form_submit('login', 'Criar Conta', ['class' => 'login-btn']);
        echo form_close();
      
      ?>

      <div class="extra-links">
        Já possui conta?
        <a href="<?php echo base_url('login'); ?>">Fazer login</a>
      </div>

    </div>

  </div>

</body>
</html>