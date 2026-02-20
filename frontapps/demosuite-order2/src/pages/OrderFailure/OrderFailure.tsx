import { useNavigate } from "react-router-dom";

import failureIcon from "@/assets/errorInfo.svg";

import { Button } from "@/components/ui";
import { continueShopping } from "@/utils/navigationUtils";
// import ThemeContext from "@/providers/ThemeProvider/ThemeProvider";
// import { DARK_THEME } from "@/common/consts/theme.const";

import styles from "./OrderFailure.module.css";
import { useAppDispatch, useAppSelector } from "@/store/hooks";
import { closeOrderFailure } from "@/store/slices/modal/modal.slice";
import classNames from "classnames";

export const OrderFailure = () => {
  // const { theme } = useContext(ThemeContext);
  const { isModalOpen } = useAppSelector((state) => state.modal);
  const dispatch = useAppDispatch();

  const navigate = useNavigate();

  const handleRetry = () => {
    if (!isModalOpen) {
      navigate("/checkout-orders");
    } else {
      dispatch(closeOrderFailure());
    }
  };

  return (
      <div className={classNames(styles.wrapper, { [styles.wrapperModal]: isModalOpen })}>
        <div className={styles.container}>
          <div className={styles.failureContainer}>
            <img
              className={styles.failureImg}
              src={failureIcon}
              alt="order failure"
            />
            <h1 className={styles.title}>Order Failed</h1>
            <p className={styles.subTitle}>
              Unfortunately, we couldn't process your order. Please try again.
            </p>
            <Button onClick={handleRetry} className={styles.retryBtn}>
              Retry Order
            </Button>
            <Button onClick={continueShopping} className={styles.continueBtn}>
              Continue Shopping
            </Button>
          </div>
        </div>
      </div>
  );
};
