import React from 'react';
import styles from './StepProgressModal.module.css';
import classNames from 'classnames';

export interface Step {
  number: number;
  title: string;
}

type Props = {
  steps: Step[];
  activeStep: number;
}

export const StepProgressModal: React.FC<Props> = ({ steps, activeStep }) => {
  return (
    <div className={styles.steps}>
      {steps &&
        steps.map((step, _) => (
          <div
            className={classNames(styles.step, {
              [styles.activeStep]: step.number === activeStep,
            })}
            key={step.number}
          >
            <div className={styles.stepLine}></div>
            <span className={styles.stepTitle}>{step.title}</span>
          </div>
        ))}
    </div>
  );
};
