# Regression Assignment

Artificial Intelligence - Assignment 06
Predicting Insurance Charges using Machine Learning

## Problem Statement

A client wants to predict the medical insurance charges of a person from several
parameters. The dataset has 1338 rows and 6 columns (age, sex, bmi, children,
smoker, charges). The target column is **charges**.

## Folder Structure

```
Regression Assignment/
└── Assignment-06(Predicting Insurance Charges using Machine Learning)/
    ├── Artificial-Intelligence-Assignment-06.pdf
    ├── Assignment-06(Predicting Insurance Charges).ipynb
    ├── Assignment-06(Predicting Insurance Charges).pdf
    ├── insurance.csv
    ├── LightGBM Insurance.sav
    └── screenshots/
        ├── 01_problem_statement_and_imports.png
        ├── 02_dataset_info.png
        ├── 03_preprocessing.png
        ├── 04_linear_ridge_models.png
        ├── 05_decision_tree_svr_models.png
        ├── 06_adaboost_random_forest.png
        ├── 07_lightgbm_xgboost.png
        ├── 08_model_comparison.png
        ├── 09_final_model_lightgbm_plot.png
        └── 10_save_and_test_model.png
```

## Data Pre-processing

- `sex` and `smoker` are text (nominal) columns. They were converted to numbers
  with `pd.get_dummies(dataset, drop_first=True)`, which gives `sex_male` and
  `smoker_yes`.
- Independent variables: `age`, `bmi`, `children`, `sex_male`, `smoker_yes`.
- Dependent variable: `charges`.
- Train / test split: 70% training (936 rows) and 30% testing (402 rows),
  `random_state=0`.

## Models and r2_score Values

| Model | Best Parameters | R2 Score |
|---|---|---|
| LightGBM Regression | learning_rate=0.05, max_depth=3, n_estimators=100 | 0.8935 |
| XGBoost Regression | learning_rate=0.05, max_depth=3, n_estimators=100 | 0.8926 |
| Random Forest Regression | criterion='absolute_error', max_depth=5, max_features=None, n_estimators=200 | 0.8871 |
| Support Vector Regression | C=10000, epsilon=10, gamma=0.1 | 0.8748 |
| AdaBoost Regression | learning_rate=0.05, n_estimators=50 | 0.8733 |
| Decision Tree Regression | criterion='absolute_error', max_depth=5, min_samples_split=2 | 0.8549 |
| Multiple Linear Regression | No tuning needed | 0.7895 |
| Ridge Regression | alpha=0.1 | 0.7894 |

## Final Model

**LightGBM Regression** is the final model with an r2_score of **0.8935**. It is
the highest score among all 8 models. LightGBM is a gradient boosting model, so
it learns non-linear patterns and feature interactions well (for example, the
effect of smoking with bmi). It also trains fast and uses low memory. The final
model is saved as `LightGBM Insurance.sav`.

## How to Run

1. Open `Assignment-06(Predicting Insurance Charges).ipynb` in Jupyter Notebook.
2. Keep `insurance.csv` in the same folder.
3. Run all cells (Kernel -> Restart & Run All).

Required packages: `pandas`, `numpy`, `matplotlib`, `scikit-learn`, `lightgbm`,
`xgboost`.

## Report

The final document with all answers, r2_score table and notebook screenshots is
`Assignment-06(Predicting Insurance Charges).pdf`.
