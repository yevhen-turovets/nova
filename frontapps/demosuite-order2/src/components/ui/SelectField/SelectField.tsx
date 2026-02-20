import React, {
    useState,
    useRef,
    useCallback,
    useEffect,
    useMemo,
} from "react";
import ReactCountryFlag from "react-country-flag";
import { debounce } from "lodash";

// images
import arrowForSelect from "@/assets/arrowForSelect.svg";
import errorIcon from "@assets/errorInfo.svg";

//hooks
import { useClickOutside, useIsMobile } from "@/hooks";

// ui
import { InputField } from "../InputField/InputField";

//styles
import styles from "./SelectField.module.css";

interface Option {
    id: number;
    name: string;
    code?: string;
    flag: string;
    tax?: number;
    created_at?: string;
    updated_at?: string;
}

interface SelectFieldProps {
    label?: string;
    options: Option[];
    value: string;
    onChange: (value: string, name: string) => void;
    required?: boolean;
    errorMessage?: string;
    className?: string;
    placeholder?: string;
    name: string;
    searchable?: boolean;
    handleSearchCity?: (e: string) => void;
    abbreviated?: boolean;
    maxWidth?: string;
}

export const SelectField: React.FC<SelectFieldProps> = ({
    label,
    options,
    value,
    onChange,
    required = false,
    errorMessage = "",
    className,
    placeholder,
    name,
    searchable = false,
    handleSearchCity,
    abbreviated = false,
    maxWidth = "100%",
}) => {
    const [isOpen, setIsOpen] = useState(false);
    const [filteredOptions, setFiltredOptions] = useState<Option[]>(options);
    const [searchQuery, setSearchQuery] = useState("");
    const [debouncedQuery, setDebouncedQuery] = useState("");
    const selectRef = useRef<HTMLDivElement>(null);
    const isMobile = useIsMobile(768);
    const [isClosing, setIsClosing] = useState(false);
    const inputRef = useRef<HTMLInputElement>(null);

    useClickOutside(selectRef, () => handleClose());

    const debouncedSearch = useCallback(
        debounce((newValue: string) => {
            if (name === "city" && handleSearchCity) {
                handleSearchCity(newValue);
            }
            setDebouncedQuery(newValue);
        }, 500),
        [handleSearchCity]
    );

    const handleSearch = (e: React.ChangeEvent<HTMLInputElement>) => {
        const query = e.target.value;

        setSearchQuery(query);
        debouncedSearch(query);
    };

    useEffect(() => {
        return () => {
            debouncedSearch.cancel();
        };
    }, [debouncedSearch]);

    const handleOptionClick = (option: Option) => {
        const valueToPass = name === "country" ? option.code : option.name;
        onChange(valueToPass as string, name);
        handleClose();
        setSearchQuery("");
        setDebouncedQuery("");
    };

    const handleClose = () => {
        if (isMobile) {
            setIsOpen(false);
            setIsClosing(false);
            setSearchQuery('');
            setDebouncedQuery("");
        } else {
            setIsClosing(true);
            setTimeout(() => {
                setIsOpen(false);
                setIsClosing(false);
                setSearchQuery('');
                setDebouncedQuery("");
            }, 200);
        }
    };

    const handleToggle = () => {
        if (isOpen && !isClosing) {
            handleClose();
        } else {
            setIsOpen(true);
        }
    };

    useEffect(() => {
        if (isOpen && searchable) {
            inputRef.current?.focus();
        }
    }, [isOpen, searchable]);

    useEffect(() => {
        setFiltredOptions(
            debouncedQuery
                ? options.filter((option) =>
                      option.name.toLowerCase().includes(debouncedQuery.toLowerCase())
                  )
                : options
        );
    }, [setFiltredOptions, options, debouncedQuery]);

    const selectedOption = useMemo(
        () =>
            options.find(
                (option) => option.code === value || option.name === value
            ),
        [options, value]
    );

    return (
        <div className={`${styles.selectField} ${isMobile ? [styles.isMobile] : ''}`} ref={selectRef} style={{
            maxWidth: maxWidth,
        }}>
            {!!label && (
                <label className={styles.label}>
                    {label}{" "}
                    {required && <span className={styles.required}>*</span>}
                </label>
            )}

            <div
                className={`${styles.selectWrapper} ${className ? className : ""} ${
                    isOpen && !isMobile ? styles.activeBorder : ""
                } ${errorMessage ? styles.errorBorder : ""}`}
                onClick={handleToggle}
            >
                {searchable && !isMobile && (
                    <input
                        name="search"
                        value={searchQuery}
                        onChange={handleSearch}
                        className={styles.search}
                        autoComplete="off"
                        ref={inputRef}
                    />
                )}
                <div className={`${styles.selectedValue} ${searchQuery.length > 0 && !isMobile ? [styles.filtered] : ''}`}>
                    <>
                        {name === "country" && (
                            <>
                                {!!selectedOption?.flag && (
                                    <ReactCountryFlag countryCode={value} svg />
                                )}
                                {selectedOption?.[abbreviated ? "code" : "name"] || (
                                    <span className={styles.placeholder}>
                                        {placeholder || "Select an option"}
                                    </span>
                                )}
                                {selectedOption?.tax !== undefined &&
                                    selectedOption?.tax !== null && (
                                        <span>{`(${selectedOption?.tax}%)`}</span>
                                    )}
                            </>
                        )}
                        {name === "city" && (
                            <>
                                {value || (
                                    <span className={styles.placeholder}>
                                        {placeholder || "Select an option"}
                                    </span>
                                )}
                            </>
                        )}
                        {name !== "city" && name !== "country" && (
                            <>
                                {selectedOption?.name || (
                                    <span className={styles.placeholder}>
                                        {placeholder || "Select an option"}
                                    </span>
                                )}
                            </>
                        )}
                    </>
                </div>
                <div
                    className={`${styles.arrow} ${
                        isOpen ? styles.arrowUp : ""
                    }`}
                >
                    <img src={arrowForSelect} alt="arrow" />
                </div>
            </div>

            {isOpen && (
                <>
                    {isMobile ? (
                        <>
                            <div
                                className={styles.overlay}
                                onClick={handleClose}
                            ></div>
                            <div className={styles.mobileModal}>
                                {searchable && (
                                    <div className={styles.searchBlock}>
                                        <InputField
                                            name="search"
                                            value={searchQuery}
                                            onChange={handleSearch}
                                            className={styles.searchInput}
                                            placeholder="Search..."
                                        />
                                    </div>
                                )}
                                <div className={styles.optionsContainer}>
                                    {!filteredOptions.length && (
                                        <div className={`${styles.option} ${styles.noMatches}`}>
                                            No matches found
                                        </div>
                                    )}
                                    {filteredOptions.map((option) => (
                                        <div
                                            key={option.id}
                                            className={`${styles.option} ${
                                                option.code === value
                                                    ? styles.active
                                                    : ""
                                            }`}
                                            onClick={() =>
                                                handleOptionClick(option)
                                            }
                                        >
                                            {name === "country" &&
                                                option.flag && (
                                                    <ReactCountryFlag
                                                        countryCode={
                                                            option?.code as string
                                                        }
                                                        svg
                                                    />
                                                )}
                                            {option.name}
                                            {option.tax !== null &&
                                                option.tax !== undefined && (
                                                    <span>{`(${option.tax}%)`}</span>
                                                )}
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </>
                    ) : (
                        <div
                            className={`${styles.optionsWrapper} ${
                                isOpen
                                    ? isClosing
                                        ? styles.closed
                                        : styles.open
                                    : ""
                            }`}
                        >
                            <div className={styles.optionsContainer}>
                                {!filteredOptions.length && (
                                    <div className={`${styles.option} ${styles.noMatches}`}>
                                        No matches found
                                    </div>
                                )}
                                {filteredOptions.map((option) => (
                                    <div
                                        key={option.id}
                                        className={`${styles.option} ${
                                            option.code === value
                                                ? styles.active
                                                : ""
                                        }`}
                                        onClick={() =>
                                            handleOptionClick(option)
                                        }
                                    >
                                        {option.flag && (
                                            <ReactCountryFlag
                                                countryCode={
                                                    option?.code as string
                                                }
                                                svg
                                            />
                                        )}
                                        <span className={styles.optionText}>
                                            {option.name}
                                        </span>
                                        {option.tax !== null &&
                                            option.tax !== undefined && (
                                                <span>{`(${option.tax}%)`}</span>
                                            )}
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}
                </>
            )}

            {errorMessage && (
                <span className={styles.errorBlock}>
                    <img src={errorIcon} alt="error icon" />
                    <span className={styles.error}>{errorMessage}</span>
                </span>
            )}
        </div>
    );
};
