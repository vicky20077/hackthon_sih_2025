from flask import Flask, request, jsonify
from flask_cors import CORS

app = Flask(__name__)
CORS(app)  # Allow cross-origin requests

# Sample student database (replace with actual DB fetch if needed)
students_data = {
    "810724243117": {
        "name": "Vigneshwaran",
        "scholarship": 20000,
        "fee_paid": 55000
    },
    # Add more students here
}

@app.route("/ai", methods=["POST"])
def ai_answer():
    try:
        data = request.get_json()
        query = data.get("query", "").lower()
        roll_no = data.get("roll_no", "")

        # Fetch student data
        student = students_data.get(roll_no)
        if not student:
            return jsonify({"answer": "Student not found."})

        # Simple keyword-based AI responses
        if "scholarship" in query:
            return jsonify({"answer": f"Your scholarship is ₹{student['scholarship']}"})
        elif "fee" in query or "paid" in query:
            return jsonify({"answer": f"Your total fee paid is ₹{student['fee_paid']}"})
        elif "name" in query:
            return jsonify({"answer": f"Your name is {student['name']}"})
        else:
            return jsonify({"answer": "I couldn't understand your question. Please ask about scholarship, fee, or name."})
    except Exception as e:
        return jsonify({"answer": f"Error: {str(e)}"})

if __name__ == "__main__":
    app.run(port=5000, debug=True)
