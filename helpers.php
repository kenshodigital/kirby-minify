<?php

declare(strict_types=1);

namespace Kensho\Minify;

use Deprecated;
use Dom\Comment;
use Dom\Document;
use Dom\HTMLDocument;
use Dom\HTMLElement;
use Dom\Node;
use Dom\Text;
use Dom\XMLDocument;
use Dom\XPath;

function html(string $source): string
{
	$document = HTMLDocument::createFromString(source: $source, options: LIBXML_HTML_NOIMPLIED);
	$xpath = new XPath(document: $document);

	/**
	 * Removes comments.
	 *
	 * @var Comment $comment
	 */
	foreach ($xpath->query(expression: '//comment()') as $comment) {
		/**
		 * Removes comments.
		 *
		 * @var Comment $comment
		 */
		$comment->parentNode->removeChild(child: $comment);
	}

	/**
	 * Removes whitespace around text nodes.
	 *
	 * @var Text $text
	 */
	foreach ($xpath->query(expression: '//text()') as $text) {
		/*
		 * Leaves preformatted text as is.
		 */
		if (!isPreformatted($text)) {
			/*
			 * Collapses whitespace into a single space.
			 */
			$text->textContent = \preg_replace(pattern: '/\s+/u', replacement: ' ', subject: $text->textContent);

			/*
			 * Strips remaining spaces around text nodes,
			 * except for text nodes between inline elements.
			 */
			if (!isInline($text->previousSibling)) {
				$text->textContent = ltrim(string: $text->textContent);
			}
			if (!isInline($text->nextSibling)) {
				$text->textContent = rtrim(string: $text->textContent);
			}
		}
	}
	return $document->saveHtml();
}

function isInline(?Node $node): bool
{
	return $node instanceof HTMLElement && in_array(needle: $node->localName, haystack: [
		'a',
		'abbr',
		'b',
		'bdi',
		'bdo',
		'br',
		'cite',
		'code',
		'data',
		'del',
		'dfn',
		'em',
		'i',
		'ins',
		'kbd',
		'mark',
		'q',
		'rp',
		'rt',
		'ruby',
		's',
		'samp',
		'small',
		'span',
		'strong',
		'sub',
		'sup',
		'time',
		'u',
		'var',
		'wbr',
	]);
}

function isPreformatted(?Node $node): bool
{
	while ($node = $node?->parentNode) {
		if ($node instanceof HTMLElement && in_array(needle: $node->localName, haystack: [
			'pre',
			'textarea',
			'script',
			'style',
		])) {
			return true;
		}
	}
	return false;
}

function xml(string $source): string
{
	$document = XMLDocument::createFromString(source: $source);
	$xpath = new XPath(document: $document);

	foreach ($xpath->query(expression: '//comment()') as $comment) {
		/**
		 * Removes comments.
		 *
		 * @var Comment $comment
		 */
		$comment->parentNode->removeChild(child: $comment);
	}
	foreach ($xpath->query(expression: '//text()') as $text) {
		/**
		 * Removes whitespace around text nodes.
		 *
		 * @var Text $text
		 */
		$text->textContent = trim(string: $text->textContent);
	}
	return $document->saveXml();
}

#[Deprecated]
function minify(Document $document): Document|HTMLDocument|XMLDocument
{
	$xpath = new XPath(document: $document);

	foreach ($xpath->query(expression: '//comment()') as $comment) {
		/**
		 * Removes comments.
		 *
		 * @var Node $comment
		 */
		$comment->parentNode->removeChild(child: $comment);
	}
	foreach ($xpath->query(expression: '//text()') as $text) {
		/**
		 * Removes whitespace around text nodes.
		 *
		 * @var Node $text
		 */
		$text->textContent = trim(string: $text->textContent);
	}
	return $document;
}
