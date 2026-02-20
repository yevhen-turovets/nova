import { useCallback, useContext } from "react";
import classNames from "classnames";

import { MoonIcon } from "../Icons/MoonIcon";
import { SunIcon } from "../Icons/SunIcon";

import ThemeContext from "@/providers/ThemeProvider/ThemeProvider";
import { DARK_THEME, LIGHT_THEME } from "@/common/consts/theme.const";

// styles
import styles from "./Toggler.module.css";

type Props = {
  isChecked: boolean;
  name: string;
  callback: () => Promise<void> | void;
  size?: "default";
  isDisabled?: boolean;
};

export const Toggler = (props: Props) => {
  const { theme } = useContext(ThemeContext);
  const {
    isChecked = false,
    isDisabled = false,
    size = "default",
    name,
    callback,
  } = props;

  const handleChange = useCallback(() => {
    if (!isDisabled) void callback();
  }, [callback, isDisabled]);

  const root = document.documentElement;
  const accentColor = getComputedStyle(root).getPropertyValue('--accent-color').trim();

  return (
    <div className={styles.toggler}>
      <div className={styles.iconMoon}>
        <MoonIcon color={theme === DARK_THEME ? "#9EA5AD" : "#9EA5AD"} />
      </div>
      <div className={styles.iconSun}>
        <SunIcon color={theme === LIGHT_THEME ? accentColor : "white"} />
      </div>
      <input
        className={classNames(styles.toggleInput, {
          [styles.checked]: isChecked,
        })}
        id={name}
        name={name}
        type="checkbox"
        checked={isChecked}
        onChange={handleChange}
      />
      <label
        className={classNames(styles.toggleLabel, {
          [styles.checked]: isChecked,
          [styles.disabled]: isDisabled,
          [styles.defaultSize]: size === "default",
        })}
        htmlFor={name}
      >
        Toggle
      </label>
    </div>
  );
};
