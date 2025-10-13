import os
from flask import Flask, request, jsonify
from flask_cors import CORS
import pandas as pd

app = Flask(__name__)
CORS(app)

# Correct path to uploads folder
BASE_DIR = "C:/xampp/htdocs/college_account_portal/uploads"
CSV_FILE = os.path.join(BASE_DIR, "student.csv")

@app.route('/fetch', methods=['POST'])
def fetch_details():
    reg_no = request.form.get('reg_no')
    info_type = request.form.get('info_type')

    try:
        if not os.path.exists(CSV_FILE):
            return jsonify({'result': '⚠️ student.csv file not found in uploads folder'})

        df = pd.read_csv(CSV_FILE)
        df['RegNo'] = df['RegNo'].astype(str)

        student = df[df['RegNo'] == reg_no].to_dict(orient='records')
        if not student:
            return jsonify({'result': '❌ Register number not found in student.csv'})
        student = student[0]

        if info_type == 'All':
            response = (
                f"Name: {student.get('Name','N/A')}\n"
                f"Fee Status: {student.get('FeeStatus','N/A')}\n"
                f"Scholarship: {student.get('Scholarship','N/A')}\n"
                f"Attendance: {student.get('Attendance','N/A')}"
            )
        else:
            field_map = {'Fee':'FeeStatus','Scholarship':'Scholarship','Attendance':'Attendance'}
            response = f"{info_type} for {student.get('Name','N/A')}: {student.get(field_map.get(info_type,''),'N/A')}"

        return jsonify({'result': response})

    except Exception as e:
        return jsonify({'result': f"⚠️ Error: {str(e)}"})

if __name__ == "__main__":
    app.run(debug=True, port=5002)
