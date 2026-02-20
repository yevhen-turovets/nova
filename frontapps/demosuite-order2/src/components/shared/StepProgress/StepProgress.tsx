import React from "react";
import styles from "./StepProgress.module.css";

interface Step {
  number: number;
  title: string;
}

interface StepProgressProps {
  steps: Step[];
  activeStep: number;
}

export const StepProgress: React.FC<StepProgressProps> = ({
  steps,
  activeStep,
}) => {
  return (
    <div className={styles.stepProgressContainer}>
      {steps.map((step, index) => (
        <React.Fragment key={step.number}>
          <div className={styles.step}>
            <div
              className={`${styles.circle} ${
                activeStep === step.number ? styles.active : ""
              }`}
            >
              {step.number}
            </div>
            <div className={styles.title}>{step.title}</div>
          </div>
          {index !== steps.length - 1 && <div className={styles.line}></div>}
        </React.Fragment>
      ))}
    </div>
  );
};
