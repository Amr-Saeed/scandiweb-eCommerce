import { useState } from "react";
import "./ProductGallery.css";

interface ProductGalleryProps {
  images: string[];
}

function ProductGallery({ images }: ProductGalleryProps) {
  const [currentIndex, setCurrentIndex] = useState(0);

  const goLeft = () => {
    setCurrentIndex((prev) => (prev > 0 ? prev - 1 : images.length - 1));
  };

  const goRight = () => {
    setCurrentIndex((prev) => (prev < images.length - 1 ? prev + 1 : 0));
  };

  if (images.length === 0) {
    return <div className="product-gallery">No images available</div>;
  }

  return (
    <div className="product-gallery" data-testid="product-gallery">
      {images.length > 1 && (
        <div className="product-gallery-thumbnails">
          {images.map((img, index) => (
            <img
              key={index}
              src={img}
              alt={`Thumbnail ${index + 1}`}
              className={`product-gallery-thumbnail${index === currentIndex ? " active" : ""}`}
              onClick={() => setCurrentIndex(index)}
            />
          ))}
        </div>
      )}
      <div className="product-gallery-main">
        <img
          className="product-gallery-main-image"
          src={images[currentIndex]}
          alt="Product"
        />
        {images.length > 1 && (
          <div className="product-gallery-arrows">
            <button className="product-gallery-arrow" onClick={goLeft}>
              &#8249;
            </button>
            <button className="product-gallery-arrow" onClick={goRight}>
              &#8250;
            </button>
          </div>
        )}
      </div>
    </div>
  );
}

export default ProductGallery;
