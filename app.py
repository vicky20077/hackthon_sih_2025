# app.py
import os
from flask import Flask, request, jsonify, send_from_directory
from flask_cors import CORS
import json
import difflib
from werkzeug.utils import secure_filename
from PIL import Image, ImageOps, ImageFilter
import pytesseract

UPLOAD_FOLDER = 'uploads'
ALLOWED_EXTENSIONS = {'png', 'jpg', 'jpeg', 'pdf'}

app = Flask(__name__)
CORS(app)
app.config['UPLOAD_FOLDER'] = UPLOAD_FOLDER
os.makedirs(UPLOAD_FOLDER, exist_ok=True)

# Load responses
with open('responses.json', 'r', encoding='utf-8') as f:
    response_data = json.load(f)

def allowed_file(filename):
    return '.' in filename and filename.rsplit('.', 1)[1].lower() in ALLOWED_EXTENSIONS

def preprocess_image_for_ocr(path):
    """
    Open image, convert to grayscale, increase contrast, maybe apply thresholding.
    """
    img = Image.open(path)
    # Convert pdf page images may need special handling - assuming image formats here.
    # Convert to grayscale and enhance edges for better OCR
    img = img.convert('L')  # grayscale
    img = ImageOps.autocontrast(img)
    img = img.filter(ImageFilter.MedianFilter(size=3))
    return img

def ocr_image(path):
    """
    Runs pytesseract OCR and returns raw text.
    """
    img = preprocess_image_for_ocr(path)
    # you can pass config for better line detection
    custom_config = r'--psm 6'  # assume a block of text
    text = pytesseract.image_to_string(img, config=custom_config)
    return text

def analyze_text_for_fields(text):
    """
    Simple analysis: split OCR text into lines, try fuzzy matching
    with keys in response_data. Return matched field -> advice list in order of detection.
    """
    lines = [ln.strip().lower() for ln in text.splitlines() if ln.strip()]
    keywords = list(response_data.keys())

    matched = []
    seen = set()
    for line in lines:
        # quick contains check first
        for key in keywords:
            if key in line and key not in seen:
                matched.append({'field': key, 'advice': response_data[key]})
                seen.add(key)
        # if not found with contains, try fuzzy match
        if not any(key in line for key in keywords):
            close = difflib.get_close_matches(line, keywords, n=1, cutoff=0.6)
            if close and close[0] not in seen:
                matched.append({'field': close[0], 'advice': response_data[close[0]]})
                seen.add(close[0])

    # If nothing matched, attempt to match keywords globally (helpful fallback)
    if not matched:
        # try matching each keyword against whole text
        for key in keywords:
            if key in text.lower() and key not in seen:
                matched.append({'field': key, 'advice': response_data[key]})
                seen.add(key)

    return matched

@app.route('/ask', methods=['POST'])
def ask():
    user_message = request.json.get('message', '').lower()

    # Fuzzy match user input to closest key
    keywords = list(response_data.keys())
    match = difflib.get_close_matches(user_message, keywords, n=1, cutoff=0.4)

    if match:
        reply = response_data[match[0]]
    else:
        reply = "Sorry, I couldn't understand that. Try asking about a field like 'bank account', 'aadhar', or 'income'."

    return jsonify({'reply': reply})

@app.route('/upload', methods=['POST'])
def upload_file():
    """
    Accepts an uploaded image/pdf (multipart/form-data, field name 'file').
    Runs OCR and returns matched fields with advice in order.
    """
    if 'file' not in request.files:
        return jsonify({'error': 'No file part'}), 400
    file = request.files['file']
    if file.filename == '':
        return jsonify({'error': 'No selected file'}), 400
    if file and allowed_file(file.filename):
        filename = secure_filename(file.filename)
        save_path = os.path.join(app.config['UPLOAD_FOLDER'], filename)
        file.save(save_path)

        try:
            text = ocr_image(save_path)
        except Exception as e:
            return jsonify({'error': 'OCR failed', 'details': str(e)}), 500

        analysis = analyze_text_for_fields(text)

        # If analysis empty, provide helpful hint / fallback
        if not analysis:
            fallback = "Couldn't detect recognizable form field labels from the image. Try taking a clearer photo or scan of the form (good lighting, straight, high resolution)."
            return jsonify({
                'analysis': [],
                'text': text,
                'message': fallback
            }), 200

        # Return analysis list
        return jsonify({
            'analysis': analysis,
            'text': text
        }), 200

    return jsonify({'error': 'File type not allowed'}), 400

@app.route('/uploads/<path:filename>')
def serve_upload(filename):
    return send_from_directory(app.config['UPLOAD_FOLDER'], filename)

if __name__ == '__main__':
    # If Tesseract is not in PATH on Windows, set pytesseract.pytesseract.tesseract_cmd
    # Example (Windows): pytesseract.pytesseract.tesseract_cmd = r'C:\Program Files\Tesseract-OCR\tesseract.exe'
    app.run(debug=True, port=5001)
