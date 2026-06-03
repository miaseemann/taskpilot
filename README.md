# TaskPilot

**TaskPilot** ist ein Fullstack-Demo-Projekt mit einem mobilen React-Native-Frontend und einem CodeIgniter-4-Backend.
Die App zeigt einen kompletten Auth- und CRUD-Flow: Registrierung, Login, Access Token, Refresh Token, Dashboard und Aufgabenverwaltung.

## Live Demo

**Backend / Landingpage:**
https://taskpilot.mia.bio

**Swagger API Dokumentation:**
https://taskpilot.mia.bio/swagger

**OpenAPI JSON:**
https://taskpilot.mia.bio/api-docs.json

**Expo App Preview:**
https://expo.dev/preview/update?message=erste+preview+version&updateRuntimeVersion=1.0.0&createdAt=2026-06-03T12%3A25%3A55.300Z&slug=exp&projectId=4a513f1e-0639-4b52-b9d1-02dfde78217c&group=4e805c43-cdb6-4351-9b4e-5baef163dc81

---

## Projektübersicht

TaskPilot besteht aus zwei Teilen:

```txt
taskpilot/
├── backend/   # CodeIgniter 4 API
└── frontend/  # Expo React Native App
```

## Features

### Frontend

* Expo React Native App
* TypeScript
* Login
* Registrierung
* Token-Speicherung
* Dashboard
* Aufgabenliste
* Aufgaben erstellen
* Aufgaben bearbeiten
* Aufgaben löschen
* modernes Mobile-UI-Design
* Verbindung zur Live-API

### Backend

* CodeIgniter 4
* JSON-Dateien statt Datenbank
* Registrierung
* Login
* Logout
* Access Token
* Refresh Token
* geschützte API-Endpunkte
* Rollen/Rechte
* Rate Limiting
* Security Logging
* Swagger/OpenAPI-Dokumentation
* Landingpage mit Expo Preview und QR-Code

---

## Tech Stack

### Frontend

* React Native
* Expo
* TypeScript
* Expo Router
* SecureStore
* Axios
* NativeWind / eigenes Styling
* Expo Linear Gradient

### Backend

* PHP
* CodeIgniter 4
* JSON Storage
* OpenAPI / Swagger
* Bearer Token Auth
* Rate Limit Filter
* Security Header
* CORS Filter

---

## API Endpunkte

| Methode | Route             | Beschreibung             | Auth |
| ------- | ----------------- | ------------------------ | ---- |
| POST    | `/api/register`   | Benutzer registrieren    | Nein |
| POST    | `/api/login`      | Benutzer einloggen       | Nein |
| POST    | `/api/refresh`    | Access Token erneuern    | Nein |
| POST    | `/api/logout`     | Benutzer ausloggen       | Ja   |
| GET     | `/api/tasks`      | Alle Aufgaben abrufen    | Ja   |
| GET     | `/api/tasks/{id}` | Einzelne Aufgabe abrufen | Ja   |
| POST    | `/api/tasks`      | Aufgabe erstellen        | Ja   |
| PUT     | `/api/tasks/{id}` | Aufgabe bearbeiten       | Ja   |
| DELETE  | `/api/tasks/{id}` | Aufgabe löschen          | Ja   |

---

## Demo Login

```json
{
  "email": "mia@test.de",
  "password": "12345678"
}
```

Nach dem Login gibt die API einen `access_token` und einen `refresh_token` zurück.

Für geschützte Endpunkte muss der Access Token als Bearer Token gesendet werden:

```http
Authorization: Bearer ACCESS_TOKEN
```

---

## Backend Setup

### Voraussetzungen

* PHP 8.1 oder neuer
* Composer
* Webserver mit Rewrite-Unterstützung
* Schreibrechte für den Ordner `writable/`

### Installation

```bash
cd backend
composer install
cp env .env
```

In der `.env`:

```env
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'
```

Lokalen Server starten:

```bash
php spark serve
```

Backend läuft dann unter:

```txt
http://localhost:8080
```

### JSON Storage

Die Daten liegen unter:

```txt
writable/data/
├── users.json
├── tokens.json
├── refresh_tokens.json
├── tasks.json
├── login_attempts.json
├── rate_limits.json
└── security_log.json
```

Die Dateien werden für dieses Demo-Projekt als einfacher Datenspeicher genutzt.

### Live Deployment

Bei CodeIgniter muss der Document Root auf den `public`-Ordner zeigen:

```txt
taskpilot/public
```

Beispiel `.env` für Live:

```env
CI_ENVIRONMENT = production

app.baseURL = 'https://taskpilot.mia.bio/'
app.forceGlobalSecureRequests = true
```

---

## Frontend Setup

### Voraussetzungen

* Node.js 20 LTS
* npm
* Expo CLI
* Expo Go App oder iOS/Android Simulator

### Installation

```bash
cd frontend
npm install
```

Starten:

```bash
npx expo start -c
```

Dann im Terminal auswählen:

```txt
i = iOS Simulator
a = Android Emulator
```

Oder den QR-Code mit Expo Go scannen.

---

## Frontend API-Konfiguration

Die API-URL liegt im Frontend z. B. unter:

```ts
export const API_URL = "https://taskpilot.mia.bio";
```

Die App nutzt diese API für:

* Registrierung
* Login
* Refresh Token
* Logout
* Aufgaben-CRUD

---

## Beispiel: Login Request

```bash
curl -X POST https://taskpilot.mia.bio/api/login \
-H "Content-Type: application/json" \
-d '{
  "email": "mia@test.de",
  "password": "12345678"
}'
```

Beispielantwort:

```json
{
  "success": true,
  "message": "Login erfolgreich.",
  "token_type": "Bearer",
  "expires_in": 3600,
  "access_token": "ACCESS_TOKEN",
  "refresh_token": "REFRESH_TOKEN",
  "user": {
    "id": 1,
    "name": "Mia",
    "email": "mia@test.de",
    "role": "admin",
    "active": true
  }
}
```

---

## Beispiel: Aufgabe erstellen

```bash
curl -X POST https://taskpilot.mia.bio/api/tasks \
-H "Content-Type: application/json" \
-H "Authorization: Bearer ACCESS_TOKEN" \
-d '{
  "title": "React Native App fertigstellen",
  "description": "Dashboard und CRUD sauber verbinden",
  "status": "open"
}'
```

---

## Sicherheit

Das Backend enthält mehrere Sicherheitsmechanismen:

* Passwort-Hashing mit `password_hash()`
* Access Tokens werden nur gehasht gespeichert
* Refresh Tokens werden nur gehasht gespeichert
* Token-Ablaufzeit
* Login-Lockout nach Fehlversuchen
* Rate Limiting
* Security Logging
* Rollen/Rechte
* CORS Filter
* Security Header
* keine Datenbank-Zugangsdaten nötig

---

## Swagger

Die API-Dokumentation wird automatisch über PHP Attributes generiert.

Swagger UI:

```txt
https://taskpilot.mia.bio/swagger
```

OpenAPI JSON:

```txt
https://taskpilot.mia.bio/api-docs.json
```

In Swagger kann der Access Token über **Authorize** eingetragen werden.

Wichtig:

```txt
Nur den Token eintragen, nicht "Bearer" davor.
```

---

## Expo Preview

Die mobile App kann über Expo Preview getestet werden:

```txt
https://expo.dev/preview/update?message=erste+preview+version&updateRuntimeVersion=1.0.0&createdAt=2026-06-03T12%3A25%3A55.300Z&slug=exp&projectId=4a513f1e-0639-4b52-b9d1-02dfde78217c&group=4e805c43-cdb6-4351-9b4e-5baef163dc81
```

Auf der Landingpage kann zusätzlich ein QR-Code eingebunden werden:

```txt
public/qr.svg
```

---

## Projektziel

TaskPilot ist als Portfolio-Projekt gedacht und zeigt:

* API-Design
* Auth-Flows
* Mobile App Entwicklung
* Frontend/Backend-Kommunikation
* sichere Token-Verarbeitung
* Swagger-Dokumentation
* Deployment einer Live-Demo

---

## Autorin

Entwickelt von **Mia Seemann**.

Portfolio:
https://mia.bio
