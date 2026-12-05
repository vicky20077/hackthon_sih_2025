# College Account Portal

A web-based college support portal that combines a Python Flask API, a browser-based frontend, and PHP upload handling. The Python service includes a keyword-based chatbot and OCR-assisted document analysis to help users identify common form fields and receive related guidance.

> **Project status:** This README describes the functionality visible in the repository. Update the feature list and setup details as the project evolves.

## Features

- **Chatbot API:** Accepts a user question and returns a response using keyword matching and fuzzy matching.
- **Document upload:** Accepts supported image and PDF file extensions through the Flask `/upload` endpoint.
- **OCR text extraction:** Uses Tesseract OCR with image preprocessing (grayscale conversion, contrast enhancement, and noise filtering).
- **Field recognition:** Checks extracted text against configured response keywords and returns matching guidance.
- **Upload storage:** Saves uploaded files in the `uploads/` directory.
- **Web interface:** Includes frontend pages and backend endpoints for the portal.
- **PHP upload component:** Includes a PHP upload handler for use with a local XAMPP environment.

## Technology Stack

| Area | Technologies |
|---|---|
| Backend API | Python, Flask, Flask-CORS |
| OCR and image processing | Tesseract OCR, pytesseract, Pillow |
| Frontend | HTML, CSS, JavaScript |
| PHP component | PHP |
| Local development environment | XAMPP, Python virtual environment |
| Data/configuration | JSON and CSV files |

## Repository Structure

```text
college_account_portal/
├── backend/              # PHP backend components and supporting pages
├── database/             # Database-related files
├── data/                 # Application data
├── frontend/             # Frontend pages and chatbot interface
├── uploads/              # Uploaded files and CSV resources
├── app.py                # Flask API, chatbot, and OCR upload endpoints
├── responses.json        # Chatbot keyword-to-response data
├── test.py               # Test/development script
├── ToDoApp.java          # Java source file
├── .gitignore
└── README.md
```

## Requirements

Install or configure the following before running the project:

- Python 3.10 or later (a compatible Python version)
- pip
- XAMPP with Apache and PHP, if you use the PHP component
- Tesseract OCR installed on your computer
- A modern web browser

## Setup and Run

### 1. Clone the repository

```bash
git clone https://github.com/vicky20077/college_account_portal.git
cd college_account_portal
```

### 2. Create and activate a Python virtual environment

**Windows PowerShell:**

```powershell
python -m venv .venv
.\.venv\Scripts\Activate.ps1
```

If PowerShell blocks script activation, run this for the current terminal session:

```powershell
Set-ExecutionPolicy -Scope Process -ExecutionPolicy RemoteSigned
.\.venv\Scripts\Activate.ps1
```

### 3. Install Python dependencies

```powershell
python -m pip install Flask flask-cors Pillow pytesseract
```

### 4. Install Tesseract OCR

Install Tesseract OCR for Windows and make sure its executable is available in your system `PATH`.

If it is not in `PATH`, configure the executable path in `app.py`:

```python
import pytesseract

pytesseract.pytesseract.tesseract_cmd = (
    r"C:\Program Files\Tesseract-OCR\tesseract.exe"
)
```

Change the path if Tesseract is installed in a different location.

### 5. Start the Flask backend

From the project root, with the virtual environment activated:

```powershell
python app.py
```

The Flask service runs on:

```text
http://127.0.0.1:5001
```

### 6. Open the frontend

Start Apache from the XAMPP Control Panel if the frontend or PHP components require Apache.

Place the project inside XAMPP's `htdocs` directory (or use the existing location), then open the relevant frontend page through:

```text
http://localhost/college_account_portal/
```

If the project uses a different entry page, open that page directly, for example:

```text
http://localhost/college_account_portal/frontend/
```

The exact page to open depends on the entry file in the `frontend/` folder.

## Flask API Endpoints

The following endpoints are implemented in `app.py`.

| Method | Endpoint | Purpose |
|---|---|---|
| `POST` | `/ask` | Receives a JSON chatbot message and returns a matching response. |
| `POST` | `/upload` | Accepts an uploaded image/PDF, extracts text using OCR, and returns recognized fields and guidance. |
| `GET` | `/uploads/<filename>` | Serves a file from the uploads directory. |

### Chatbot request example

```http
POST http://127.0.0.1:5001/ask
Content-Type: application/json
```

```json
{
  "message": "bank account"
}
```

Example response shape:

```json
{
  "reply": "Response configured for the matched keyword"
}
```

The actual reply is determined by the entries in `responses.json`.

### Document upload

Send a `multipart/form-data` request to `/upload` with the file field named `file`.

Supported filename extensions in the current Flask implementation:

- `.png`
- `.jpg`
- `.jpeg`
- `.pdf`

The OCR implementation currently preprocesses the uploaded file using Pillow before passing it to Tesseract. PDF uploads may require additional PDF-to-image handling; configure and test that workflow if you need OCR on PDF documents.

## Configuration

- **Chatbot responses:** Edit `responses.json` to update the keywords and their corresponding guidance.
- **Upload directory:** The Flask application uses the `uploads/` directory.
- **Flask port:** The application currently starts on port `5001`.
- **Tesseract path:** Set `pytesseract.pytesseract.tesseract_cmd` in `app.py` if the executable is not available through `PATH`.

## Troubleshooting

**`ModuleNotFoundError`**

Activate the virtual environment and install the dependencies:

```powershell
.\.venv\Scripts\Activate.ps1
python -m pip install Flask flask-cors Pillow pytesseract
```

**Tesseract executable not found**

Install Tesseract OCR and add its installation directory to `PATH`, or set the explicit executable path in `app.py`.

**Frontend cannot reach the Flask API**

Make sure the Flask server is running at `http://127.0.0.1:5001` and that the frontend is configured to call the same address. Check browser console errors and CORS configuration.

**Port 5001 is already in use**

Stop the other process using the port or change the port in the `app.run(...)` statement in `app.py`.

## Security and Privacy

- Do not commit real student records, personal documents, passwords, API keys, database credentials, or confidential college information.
- Keep private configuration in environment variables or an ignored local configuration file.
- Review uploaded files before publishing the repository. Use synthetic sample data for public demonstrations.
- Add authentication, authorization, upload size limits, and file-content validation before deploying for real users.
- Do not use Flask's development server with `debug=True` as a production server.

## Future Improvements

- Add a `requirements.txt` file for reproducible Python installation.
- Add automated tests for chatbot matching and document upload.
- Improve PDF OCR by converting PDF pages to images before text extraction.
- Add stronger validation and access controls for uploaded documents.
- Document the database schema and the PHP upload workflow.

## Author

**Vigneshwaran (vicky20077)**

- GitHub: [@vicky20077](https://github.com/vicky20077)
- Repository: [college_account_portal](https://github.com/vicky20077/college_account_portal)

---

If you find an issue or have a suggestion, feel free to open an issue in the GitHub repository.
