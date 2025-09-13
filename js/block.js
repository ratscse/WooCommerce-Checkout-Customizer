const { registerBlockType } = wp.blocks;
const { TextareaControl } = wp.components;
const { useBlockProps } = wp.blockEditor;

registerBlockType('custom/textarea-block', {
    title: 'Textarea Block',
    icon: 'edit',
    category: 'common',
    attributes: {
        content: {
            type: 'string',
            default: '',
        },
    },
    edit: ({ attributes, setAttributes }) => {
        const blockProps = useBlockProps();

        return (
            <div {...blockProps}>
                <label>Enter your text:</label>
                <TextareaControl
                    value={attributes.content}
                    onChange={(newContent) => setAttributes({ content: newContent })}
                    placeholder="Type something..."
                />
            </div>
        );
    },
    save: ({ attributes }) => {
        return <p>{attributes.content}</p>;
    },
});
