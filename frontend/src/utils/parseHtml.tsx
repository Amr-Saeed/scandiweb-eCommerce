import React from "react";

function convertNode(node: ChildNode, index: number): React.ReactNode {
  if (node.nodeType === Node.TEXT_NODE) {
    return node.textContent;
  }

  if (node.nodeType !== Node.ELEMENT_NODE) {
    return null;
  }

  const el = node as Element;
  const tag = el.tagName.toLowerCase();

  const allowedTags: Record<string, string> = {
    p: "p",
    div: "div",
    span: "span",
    h1: "h1",
    h2: "h2",
    h3: "h3",
    h4: "h4",
    h5: "h5",
    h6: "h6",
    ul: "ul",
    ol: "ol",
    li: "li",
    strong: "strong",
    b: "b",
    em: "em",
    i: "i",
    a: "a",
    br: "br",
  };

  const reactTag = allowedTags[tag];
  if (!reactTag) {
    // Render children of unknown tags
    const children = Array.from(el.childNodes).map((child, i) =>
      convertNode(child, i),
    );
    return React.createElement(React.Fragment, { key: index }, ...children);
  }

  if (tag === "br") {
    return React.createElement("br", { key: index });
  }

  const children = Array.from(el.childNodes).map((child, i) =>
    convertNode(child, i),
  );

  const props: Record<string, unknown> = { key: index };

  if (tag === "a") {
    const href = el.getAttribute("href");
    if (href) {
      props.href = href;
      props.target = "_blank";
      props.rel = "noopener noreferrer";
    }
  }

  return React.createElement(reactTag, props, ...children);
}

export function parseHtml(html: string): React.ReactNode[] {
  if (!html || !html.trim()) {
    return [];
  }

  const parser = new DOMParser();
  const doc = parser.parseFromString(html, "text/html");
  const nodes = Array.from(doc.body.childNodes);

  return nodes
    .map((node, index) => convertNode(node, index))
    .filter((node) => node !== null && node !== "");
}
