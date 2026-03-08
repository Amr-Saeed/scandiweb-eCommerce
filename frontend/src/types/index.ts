export interface Currency {
  label: string;
  symbol: string;
}

export interface Price {
  amount: number;
  currency: Currency;
}

export interface AttributeItem {
  id: string;
  displayValue: string;
  value: string;
}

export interface AttributeSet {
  id: string;
  name: string;
  type: string;
  items: AttributeItem[];
}

export interface Product {
  id: string;
  name: string;
  inStock: boolean;
  gallery: string[];
  description: string;
  category: string;
  brand: string;
  attributes: AttributeSet[];
  prices: Price[];
}

export interface Category {
  name: string;
}

export interface SelectedAttribute {
  attributeSetId: string;
  attributeItemId: string;
}

export interface CartItem {
  product: Product;
  selectedAttributes: SelectedAttribute[];
  quantity: number;
}
