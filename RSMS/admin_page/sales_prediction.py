import pandas as pd
import numpy as np
from sklearn.model_selection import train_test_split
from sklearn.linear_model import LinearRegression
from flask import Flask, request, jsonify
import logging

# Initialize Flask app
app = Flask(__name__)
logging.basicConfig(level=logging.INFO)

# Function to train the model
def train_model(data):

    
    df = pd.DataFrame(data)
    
    # Convert the 'date' column to datetime and extract the month
    df['date'] = pd.to_datetime(df['date'], errors='coerce')
    df['month'] = df['date'].dt.month  # Extract the month
    
    # Drop rows with missing 'date' or 'sales'
    df = df.dropna(subset=['date', 'sales'])
    
    # Convert 'sales' to numeric and drop invalid rows
    df['sales'] = pd.to_numeric(df['sales'], errors='coerce')
    df = df.dropna(subset=['sales'])
    
    if df.shape[0] < 2:
        raise ValueError("Not enough data.")

    # Remove outliers (optional)
    z_scores = np.abs((df['sales'] - df['sales'].mean()) / df['sales'].std())
    df = df[z_scores < 3]
    
    # Features (month) and target (sales)
    X = df[['month']]  # Use month as the feature
    y = df['sales']
    
    # Split data
    X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

    # Train model
    model = LinearRegression()
    model.fit(X_train, y_train)
    
    logging.info(f"Model trained with Coefficients: {model.coef_}, Intercept: {model.intercept_}")
    return model

# Route to predict sales
@app.route('/predict', methods=['POST'])
def predict_sales():
    try:
        # Parse request JSON
        data = request.json
        if 'sales_data' not in data or 'future_date' not in data:
            return jsonify({'error': 'Missing data.'}), 400
        
        sales_data = data['sales_data']
        future_date = data['future_date']

        # Validate sales_data format
        if not isinstance(sales_data, list) or not all('date' in entry and 'sales' in entry for entry in sales_data):
            return jsonify({'error': 'Invalid sales_data format.'}), 400
        
        # Train model
        model = train_model(sales_data)

        # Convert future date to month
        future_date_month = pd.Timestamp(future_date).month

        # Predict sales based on the future month
        prediction = model.predict(np.array([[future_date_month]]))
        return jsonify({'predicted_sales': prediction[0]}), 200

    except ValueError as ve:
        logging.error(f"ValueError: {ve}")
        return jsonify({'error': str(ve)}), 400
    except Exception as e:
        logging.error(f"Exception: {e}")
        return jsonify({'error': str(e)}), 500

if __name__ == '__main__':
    app.run(port=8080)
