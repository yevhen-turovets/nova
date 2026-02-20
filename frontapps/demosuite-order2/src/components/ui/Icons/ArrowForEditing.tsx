export const ArrowForEditing = ({
  color: color = "#CED2D6",
}: {
  color?: string;
}) => {
  return (
    <svg
      width="18"
      height="18"
      viewBox="0 0 18 18"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
    >
      <path
        fillRule="evenodd"
        clipRule="evenodd"
        d="M4.70715 6.48849C4.97587 6.2301 5.40318 6.23848 5.66156 6.5072L9 10.0512L12.3384 6.5072C12.5968 6.23848 13.0241 6.2301 13.2928 6.48849C13.5616 6.74687 13.5699 7.17418 13.3116 7.4429L9.48656 11.4929C9.3593 11.6253 9.18361 11.7 9 11.7C8.81639 11.7 8.6407 11.6253 8.51344 11.4929L4.68844 7.4429C4.43005 7.17418 4.43843 6.74687 4.70715 6.48849Z"
        fill={color}
      />
    </svg>
  );
};
