# 🎮 GameLog

Um sistema pessoal de registro e organização de jogos finalizados, com autenticação usando Firebase e backend feito com Laravel.

---

## 🔐 Funcionalidades
- Cadastro e login com Firebase Authentication
- Registro de jogos com nome, status, nota e data de conclusão
- Integração com Firebase Realtime Database
- Backend em Laravel com rotas protegidas
- Interface leve, limpa e 100% responsiva

---

## 🛠️ Tecnologias usadas
- Laravel (PHP)
- Firebase (Auth + Realtime DB)
- HTML + CSS
- JavaScript (ES6)
- Blade

---

## 📸 Imagem do projeto
![GameLog](screenshot2.png)

---

## ▶️ Como rodar localmente

```bash
git clone https://github.com/IgorFariasValentim/gamelog.git
cd gamelog

composer install
cp .env.example .env
php artisan key:generate

# Configure o Firebase no .env
# E depois:
php artisan serve
