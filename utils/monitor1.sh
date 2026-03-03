#!/bin/bash

# curl -s -A "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36" \
#      -H "Accept-Language: en-US,en;q=0.9" \
#      -H "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8" \
#      "https://www.hermes.com/jp/ja/category/leather-goods/bags-and-clutches/#|" | \

PREV=/tmp/prev.txt
NOW=/tmp/now.txt
FILE=/tmp/diff.txt
RECIPIENT=yrjie@qq.com

curl 'https://www.hermes.com/jp/ja/category/leather-goods/bags-and-clutches/#|' \
    -H 'user-agent: Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/87.0.4280.66 Safari/537.36' \
    -H 'accept-language: en-US,en;q=0.9' \
    --compressed | \
egrep -o 'href="/jp/ja/product/バッグ[^"]*"' | \
sed 's/href="//;s/"$//' | \
sort -u > $NOW
diff $PREV $NOW | grep ">" > $FILE
# NOW_CONTENT=$(cat now.txt)
# DIFF_CONTENT=$(cat diff.txt) 
# echo "{\"now\": \"${NOW_CONTENT}\", \"diff\": \"${DIFF_CONTENT}\"}"

if grep -q -E "ピコタン|ガーデン" $FILE; then
# if grep -q -E "アンクラージュ" $FILE; then    
    echo "found key, sending mail"
    
    # 获取当前时间作为邮件主题的一部分
    CURRENT_TIME=$(date "+%Y-%m-%d %H:%M:%S")
    
    # 邮件主题
    SUBJECT="Check hermes - $CURRENT_TIME"
    
    # 邮件正文头部信息
    {
        echo "https://www.hermes.com/jp/ja/category/leather-goods/bags-and-clutches/#|"
        echo ""
        cat "$FILE"
    } | mail -s "$SUBJECT" "$RECIPIENT"
    
    # 检查邮件发送是否成功
    if [ $? -eq 0 ]; then
        echo "mail sent to $RECIPIENT"
    else
        echo "email failed"
        exit 1
    fi
else
    echo "No key found, skipped"
fi
cp $NOW $PREV

