import React, { forwardRef, useContext } from "react";
import { motion } from "framer-motion";
import classNames from "classnames";

import { useAppDispatch, useAppSelector } from "@/store/hooks";
import { setActiveStep } from "@/store/slices/checkoutOrder/checkoutOrder.slice";
import {
  StepData,
  StepOneData,
  StepThreeData,
  StepTwoData,
  StepType,
} from "@/store/slices/checkoutOrder/checkoutOrder.types";

import ThemeContext from "@/providers/ThemeProvider/ThemeProvider";

import { RequiredDetailsStepOne } from "../RequiredDetailsStepOne/RequiredDetailsStepOne";
import { RequiredDetailsStepThree } from "../RequiredDetailsStepThree/RequiredDetailsStepThree";
import { RequiredDetailsStepTwo } from "../RequiredDetailsStepTwo/RequiredDetailsStepTwo";

import { BillingInformationIcon } from "@/components/ui/Icons/BillingInformation";
import { DeliveryMethodsIcon } from "@/components/ui/Icons/DeliveryMethods";
import { PaymentMethodsIcon } from "@/components/ui/Icons/PaymentMethods";
import { ArrowForEditing } from "@/components/ui/Icons/ArrowForEditing";

import { LIGHT_THEME } from "@/common/consts/theme.const";

import styles from "./RequiredDetails.module.css";

type TStepsData = {
  step: keyof StepData;
  title: string;
  placeholder: string;
  component: React.ReactNode;
  icon: JSX.Element;
};

export const RequiredDetails = forwardRef<HTMLDivElement>(
    (_, ref) => {
  const dispatch = useAppDispatch();
  const { theme } = useContext(ThemeContext);
  const { activeStep, steps } = useAppSelector((state) => state.checkoutOrders);

  const stepsData: TStepsData[] = [
    {
      step: 1,
      title: "Billing Information",
      placeholder: "",
      component: <RequiredDetailsStepOne />,
      icon: <BillingInformationIcon />,
    },
    {
      step: 2,
      title: "Delivery Methods",
      placeholder: "Enter your billing information",
      component: <RequiredDetailsStepTwo />,
      icon: <DeliveryMethodsIcon />,
    },
    {
      step: 3,
      title: "Payment Methods",
      placeholder: "For better comunication",
      component: <RequiredDetailsStepThree />,
      icon: <PaymentMethodsIcon />,
    },
  ];

  const handleOpenStep = (step: keyof StepData) => {
    dispatch(setActiveStep(step));
  };

  const formatStepData = (
    step: keyof StepData,
    stepData: StepType<typeof step>
  ): string => {
    if (!stepData) return "";

    switch (step) {
      case 1: {
        const stepOne = stepData as StepOneData;
        return `${stepOne.firstName} ${stepOne.lastName}, ${stepOne.city}, ${stepOne.country}, ${stepOne.address}, ${stepOne.postalCode}, ${stepOne.email}`;
      }

      case 2: {
        const stepTwo = stepData as StepTwoData;
        return `${stepTwo.description}`;
      }

      case 3: {
        const stepThree = stepData as StepThreeData;
        return `${stepThree.paymentMethod.name}`;
        // const maskedCardNumber = `${stepThree.cardNumber.slice(
        //   0,
        //   4
        // )} **** **** ${stepThree.cardNumber.slice(-4)}`;
        // return `${maskedCardNumber}, ${stepThree.nameOnCard}, ${stepThree.expirationDate}`;
      }

      default:
        return "";
    }
  };

  const getArrowColor = (
    step: keyof StepData,
    activeStep: keyof StepData,
    steps: StepData
  ) => {
    if (!steps[step as keyof StepData] && step !== activeStep) {
      return theme === LIGHT_THEME ? "#CED2D6" : "#454C52";
    }
    return theme === LIGHT_THEME ? "#454C52" : "#9ea5ad";
  };

  const itemVariants = {
    hidden: { opacity: 0, y: -50 },
    visible: { opacity: 1, y: 0 },
  };

  return (
    <motion.div ref={ref} className={styles.wrapper} variants={itemVariants}>
      <h1>Required Details</h1>
      {stepsData.map((step) => (
        <div className={styles.stepWrapper} key={step.step}>
          <div
            className={classNames(styles.step, {
              [styles.stepInnerNotActive]:
                !steps[step.step] && step.step !== activeStep,
            })}
          >
            <div className={styles.stepInner}>
              {React.cloneElement(step.icon, {
                color: getArrowColor(step.step, activeStep, steps),
              })}
              <div className={styles.stepPlaceholder}>
                <div className={styles.titleBlock}>
                  <h2 className={styles.stepTitle}>{step.title}</h2>
                  {!!steps[step.step] && (
                    <div className={styles.status}>Completed</div>
                  )}
                </div>
                {step.step !== activeStep && (
                  <div className={styles.stepPlaceholderText}>
                    {steps[step.step]
                      ? formatStepData(step.step, steps[step.step])
                      : step.placeholder}
                  </div>
                )}
              </div>
            </div>
            {step.step !== activeStep && (
              <div
                onClick={() =>
                  steps[step.step] ? handleOpenStep(step.step) : () => {}
                }
                className={classNames(styles.actionWrapper, {
                  [styles.inactiveActionWrapper]:
                    !steps[step.step] && step.step !== activeStep,
                })}
              >
                <span className={styles.actionText}>Edit</span>
                <ArrowForEditing
                  color={getArrowColor(step.step, activeStep, steps)}
                />
              </div>
            )}
          </div>
          {activeStep === step.step && <div>{step.component}</div>}
        </div>
      ))}
    </motion.div>
  );
});
