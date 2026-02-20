import styles from "./PageLoader.module.css";

export const PageLoader = () => {
    return (
        <div className={styles.loading}>
            <div className={styles.spinner}></div>
        </div>
    );
};
