from flask import Flask, request, jsonify
import json
import difflib
from flask_cors import CORS

app = Flask(__name__)
CORS(app)  # Allow cross-origin requests from PHP frontend

# Load responses
with open('responses.json', 'r') as f:
    response_data = json.load(f)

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

if __name__ == '__main__':
    app.run(debug=True,port=5001)
