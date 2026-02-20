import { useState } from "react";
import notificationAlert from "@/assets/notificationIcon.svg";
import styles from "./NotificationAlert.module.css";
import { Close } from "@/components/ui/Icons/Close";

export const NotificationAlert = () => {
  const [closeNotification, setCloseNotification] = useState(false);


  return(
    !closeNotification && (
      <div className={styles.notificationAlert}>
        <img src={notificationAlert} alt="notification alert" />
        <div className={styles.notificationText}>
          <h5 className={styles.alertHeadline}>Alert headline text</h5>
          <p className={styles.alertText}>
            Here is some supporting text for the user to better
            understand what the alert is all about. Describe what has
            happened and what changed for the user.
          </p>
        </div>
        <div
          onClick={() => setCloseNotification(true)}
          className={styles.closeIcon}
        >
          <Close color="#2F9461" />
        </div>
      </div>
    )
  );
}

export default NotificationAlert;