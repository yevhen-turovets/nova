export function conrtHexToRGBA(hex: string, alpha: number = 1): string {
    const [r, g, b] = hex.match(/\w\w/g)?.map((x) => parseInt(x, 16)) || [0, 0, 0];
    return `rgba(${r}, ${g}, ${b}, ${alpha})`;
  }
