import React from "react";
import styles from "./AddOnsBlock.module.css";

type Props = {
    options: string[] | undefined[];
};

export const AddOnsBlock: React.FC<Props> = ({ options = [] }) => {
    if (options.length) {
        return (
            <div className={styles.addOnsBlock}>
                <div className={styles.addOnsTitle}>Discount Bundle</div>
                <div className={styles.addOnsContent}>
                    <div className={styles.addOnsOptions}>
                        {options.map((item, i) => (
                            <p key={i}>{item && item[0]}</p>
                        ))}
                    </div>
                    <div className={styles.addOnsPrice}>
                        {options.map((item, i) => (
                            <p key={i}>{`+ $${item && item[1]}`}</p>
                        ))}
                    </div>
                </div>
            </div>
        );
    }
};
