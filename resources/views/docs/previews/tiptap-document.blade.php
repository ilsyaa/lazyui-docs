@php
$demoCode = <<<'BLADE'
<x-lazy::tiptap-document
    id="docs-nda-editor"
    name="document_html"
    filename="non-disclosure-agreement"
    page-format="A4"
    header-left="Non-disclosure agreement"
    header-right="LazyUI Document"
    footer-left="LazyUI © 2026"
    footer-center="Confidential"
    footer-right="1 of 1"
    upload-url="{{ route('docs.demo.tiptap.upload') }}"
>
    <blockquote>
        <p>This demo shows how easily you can edit and export Word-style documents inside Laravel apps using LazyUI. Import a <code>.docx</code> file, customize page margins, headers &amp; footers, switch to split preview, or download straight back to DOCX &amp; PDF.</p>
    </blockquote>
    <h1>NON-DISCLOSURE AGREEMENT</h1>
    <p>This Non-Disclosure Agreement (<strong>"Agreement"</strong>) is entered into as of <strong>[Effective Date]</strong> by and between <strong>[Disclosing Party Name]</strong>, organized under the laws of <strong>[Jurisdiction]</strong>, and <strong>[Receiving Party Name]</strong>.</p>
    <p>This handling matrix summarizes representative Confidential Information categories and the protections required by this Agreement:</p>
    <table>
        <tr>
            <th>Information category</th>
            <th>Examples covered by Section 2</th>
            <th>Required handling</th>
        </tr>
        <tr>
            <td>Technical and product</td>
            <td>Product designs, inventions, technical data, software, and algorithms</td>
            <td>Limit access to Representatives who need the Information for the Purpose.</td>
        </tr>
        <tr>
            <td>Commercial and financial</td>
            <td>Financial information, pricing, business methods, and strategic plans</td>
            <td>Use solely for the Purpose and do not disclose without prior written consent.</td>
        </tr>
        <tr>
            <td>Customer and market</td>
            <td>Customer lists, marketing materials, and third-party confidential information</td>
            <td>Apply at least commercially reasonable care and honor all third-party restrictions.</td>
        </tr>
    </table>
</x-lazy::tiptap-document>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Document Editor (DOCX / PDF / Page Setup)"
        description="Try Zoom, Font Family search, Font Size, Text Color, Document Settings drawer (right), Import/Download DOCX & PDF, Split Preview, and Fullscreen."
        :code="$demoCode"
        bare
    >
        <x-lazy::tiptap-document
            id="docs-nda-editor"
            name="document_html"
            filename="non-disclosure-agreement"
            page-format="A4"
            header-left="Non-disclosure agreement"
            header-right="LazyUI Document"
            footer-left="LazyUI © 2026"
            footer-center="Confidential"
            footer-right="1 of 1"
            upload-url="{{ route('docs.demo.tiptap.upload') }}"
            height="760px"
        >
            <blockquote>
                <p>This demo shows how easily you can edit and export Word-style documents inside Laravel apps using LazyUI. Import a <code>.docx</code> file, customize page margins, headers &amp; footers, switch to split preview, or download straight back to DOCX &amp; PDF.</p>
            </blockquote>
            <h1>NON-DISCLOSURE AGREEMENT</h1>
            <p>This Non-Disclosure Agreement (<strong>"Agreement"</strong>) is entered into as of <strong>[Effective Date]</strong> by and between <strong>[Disclosing Party Name]</strong>, a <strong>[Entity Type]</strong> organized under the laws of <strong>[Jurisdiction]</strong>, with its principal place of business at <strong>[Address]</strong> (<strong>"Disclosing Party"</strong>), and <strong>[Receiving Party Name]</strong>, a <strong>[Entity Type]</strong> organized under the laws of <strong>[Jurisdiction]</strong>, with its principal place of business at <strong>[Address]</strong> (<strong>"Receiving Party"</strong>). Party and Receiving Party may each be referred to herein as a <strong>"Party"</strong> and collectively as the <strong>"Parties."</strong></p>
            <p>This handling matrix summarizes representative Confidential Information categories and the protections required by this Agreement:</p>
            <table>
                <tr>
                    <th>Information category</th>
                    <th>Examples covered by Section 2</th>
                    <th>Required handling</th>
                </tr>
                <tr>
                    <td>Technical and product</td>
                    <td>Product designs, inventions, technical data, software, and algorithms</td>
                    <td>Limit access to Representatives who need the Information for the Purpose.</td>
                </tr>
                <tr>
                    <td>Commercial and financial</td>
                    <td>Financial information, pricing, business methods, and strategic plans</td>
                    <td>Use solely for the Purpose and do not disclose without prior written consent.</td>
                </tr>
                <tr>
                    <td>Customer and market</td>
                    <td>Customer lists, marketing materials, and third-party confidential information</td>
                    <td>Apply at least commercially reasonable care and honor all third-party restrictions.</td>
                </tr>
                <tr>
                    <td>Derived materials</td>
                    <td>Analyses, summaries, and reports prepared from disclosed information</td>
                    <td>Protect and return or destroy them on the same terms as the source material.</td>
                </tr>
            </table>
        </x-lazy::tiptap-document>
    </x-docs.preview>
</div>
