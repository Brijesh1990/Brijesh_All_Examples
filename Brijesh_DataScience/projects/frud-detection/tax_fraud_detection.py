"""
TAX FRAUD DETECTION PROJECT
===========================

Detect potential tax fraud using data science and machine learning.
This script demonstrates data preprocessing, model training, and evaluation
on a synthetic dataset (can be replaced with a real one).

Author: Your Name
Date: 2025
"""

# -----------------------------
# STEP 1: IMPORT LIBRARIES
# -----------------------------
import numpy as np
import pandas as pd
import seaborn as sns
import matplotlib.pyplot as plt

from sklearn.model_selection import train_test_split
from sklearn.preprocessing import StandardScaler
from sklearn.metrics import classification_report, confusion_matrix
from xgboost import XGBClassifier
from imblearn.over_sampling import SMOTE
import joblib
import os

# -----------------------------
# STEP 2: GENERATE OR LOAD DATA
# -----------------------------

def create_synthetic_data(n_samples=5000, random_state=42):
    np.random.seed(random_state)
    data = pd.DataFrame({
        'income': np.random.normal(50000, 15000, n_samples),
        'declared_tax': np.random.normal(12000, 5000, n_samples),
        'deductions': np.random.normal(3000, 1000, n_samples),
        'age': np.random.randint(20, 70, n_samples),
        'dependents': np.random.randint(0, 5, n_samples)
    })
    
    # Create fraud label
    data['fraud'] = np.where(
        (data['declared_tax'] < 0.1 * data['income']) & (data['deductions'] > 5000),
        1, 0
    )
    
    return data

# Create dataset
data = create_synthetic_data()
print("Dataset created successfully.")
print(data.head())

# -----------------------------
# STEP 3: EXPLORATORY DATA ANALYSIS (optional)
# -----------------------------

def visualize_data(df):
    sns.countplot(x='fraud', data=df)
    plt.title('Fraud Distribution')
    plt.show()
    
    sns.pairplot(df.sample(500), hue='fraud')
    plt.show()

# Uncomment below to visualize (optional)
# visualize_data(data)

# -----------------------------
# STEP 4: DATA PREPROCESSING
# -----------------------------
X = data.drop('fraud', axis=1)
y = data['fraud']

# Train-test split
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

# Scale features
scaler = StandardScaler()
X_train_scaled = scaler.fit_transform(X_train)
X_test_scaled = scaler.transform(X_test)

print("\nData preprocessing completed.")
print(f"Train shape: {X_train.shape}, Test shape: {X_test.shape}")

# -----------------------------
# STEP 5: HANDLE CLASS IMBALANCE
# -----------------------------
sm = SMOTE(random_state=42)
X_train_resampled, y_train_resampled = sm.fit_resample(X_train_scaled, y_train)
print(f"\nAfter SMOTE - Fraud cases: {sum(y_train_resampled)} / {len(y_train_resampled)}")

# -----------------------------
# STEP 6: TRAIN MODEL (XGBoost)
# -----------------------------
model = XGBClassifier(use_label_encoder=False, eval_metric='logloss', random_state=42)
model.fit(X_train_resampled, y_train_resampled)
print("\nModel training completed.")

# -----------------------------
# STEP 7: EVALUATION
# -----------------------------
y_pred = model.predict(X_test_scaled)

print("\nConfusion Matrix:")
print(confusion_matrix(y_test, y_pred))
print("\nClassification Report:")
print(classification_report(y_test, y_pred))

# -----------------------------
# STEP 8: SAVE MODEL AND SCALER
# -----------------------------
os.makedirs("models", exist_ok=True)
joblib.dump(model, "models/tax_fraud_model.pkl")
joblib.dump(scaler, "models/scaler.pkl")

print("\n✅ Model and scaler saved in 'models/' directory.")

# -----------------------------
# STEP 9: OPTIONAL - MODEL EXPLANATION (SHAP)
# -----------------------------
try:
    import shap
    print("\nRunning SHAP explainability (optional)...")
    explainer = shap.Explainer(model, X_test_scaled)
    shap_values = explainer(X_test_scaled[:200])
    shap.summary_plot(shap_values, X_test)
except ImportError:
    print("\nSHAP not installed. Run 'pip install shap' to enable explainability.")
