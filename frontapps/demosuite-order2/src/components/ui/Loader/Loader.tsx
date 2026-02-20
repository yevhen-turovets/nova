import classNames from "classnames";
import styles from "./Loader.module.css";

export const Loader = ({small = false, xs = false}: { small?: boolean, xs?: boolean }) => {
    return (
        <div className={classNames(styles.wrapper, {[styles.smallWrapper]: small}, {[styles.xs]: xs})}>
            <div className={styles.loader}></div>
        </div>
    );
};
