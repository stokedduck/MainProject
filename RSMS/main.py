import pandas as pd
import numpy as np
from sklearn.linear_model import LinearRegression
from flask import Flask, request, jsonify
import logging

# -------------------- APP SETUP --------------------
app = Flask(__name__)
logging.basicConfig(level=logging.INFO)


# -------------------- MODEL TRAINING --------------------
def train_model(sales_data):
    df = pd.DataFrame(sales_data)

    # Validate columns
    if 'date' not in df.columns or 'sales' not in df.columns:
        raise ValueError("sales_data must contain 'date' and 'sales'")

    # Convert data types
    df['date'] = pd.to_datetime(df['date'], errors='coerce')
    df['sales'] = pd.to_numeric(df['sales'], errors='coerce')

    # Drop invalid rows
    df = df.dropna()

    if len(df) < 5:
        raise ValueError("At least 5 valid data points are required")

    # Sort by date
    df = df.sort_values('date')

    # Convert date to numeric (time-based feature)
    df['date_ordinal'] = df['date'].map(pd.Timestamp.toordinal)

    X = df[['date_ordinal']]
    y = df['sales']

    # Train model
    model = LinearRegression()
    model.fit(X, y)

    logging.info(f"Model trained | Coef: {model.coef_[0]} | Intercept: {model.intercept_}")

    return model


# -------------------- PREDICTION API --------------------
@app.route('/predict', methods=['POST'])
def predict_sales():
    try:
        data = request.get_json()

        if not data:
            return jsonify({"error": "Invalid JSON"}), 400

        if 'sales_data' not in data or 'future_date' not in data:
            return jsonify({"error": "Missing sales_data or future_date"}), 400

        sales_data = data['sales_data']
        future_date = data['future_date']

        # Train model
        model = train_model(sales_data)

        # Convert future date
        future_date = pd.to_datetime(future_date, errors='coerce')
        if pd.isna(future_date):
            return jsonify({"error": "Invalid future_date format"}), 400

        future_ordinal = future_date.toordinal()

        # Predict
        predicted_sales = model.predict([[future_ordinal]])[0]

        return jsonify({
            "future_date": future_date.strftime('%Y-%m-%d'),
            "predicted_sales": round(float(predicted_sales), 2)
        }), 200

    except ValueError as ve:
        logging.error(ve)
        return jsonify({"error": str(ve)}), 400

    except Exception as e:
        logging.error(e)
        return jsonify({"error": "Internal Server Error"}), 500


# -------------------- RUN SERVER --------------------
if __name__ == "__main__":
    app.run(debug=True, port=80)
