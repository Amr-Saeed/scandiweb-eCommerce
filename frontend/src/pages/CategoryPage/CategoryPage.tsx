import { useParams } from "react-router-dom";
import { useQuery } from "@apollo/client/react";
import { GET_PRODUCTS } from "../../graphql/queries";
import { Product } from "../../types";
import ProductCard from "../../components/ProductCard/ProductCard";
import "./CategoryPage.css";

function CategoryPage() {
  const { category } = useParams<{ category?: string }>();
  const activeCategory = category || "all";

  const { data, loading, error } = useQuery<{ products: Product[] }>(
    GET_PRODUCTS,
    { variables: { category: activeCategory } },
  );

  if (loading) {
    return <div className="category-page-loading">Loading...</div>;
  }

  if (error) {
    return <div className="category-page-error">Error loading products</div>;
  }

  return (
    <div className="category-page">
      <h1 className="category-page-title">{activeCategory}</h1>
      <div className="category-page-grid">
        {data?.products.map((product) => (
          <ProductCard key={product.id} product={product} />
        ))}
      </div>
    </div>
  );
}

export default CategoryPage;
